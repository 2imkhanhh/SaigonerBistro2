/* ==========================================================================
   Sàigòner Bistro — Vanilla JavaScript (Dark Luxury Edition)
   Zero dependencies, lightweight, smooth editorial choreography.
   ========================================================================== */

(function () {
  'use strict';

  document.documentElement.classList.add('js-ready');
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ------------------------------------------------------------------------
     1. Floating -> Frosted Obsidian Sticky Header
     ------------------------------------------------------------------------ */
  const header = document.querySelector('.site-header');
  if (header) {
    const onScroll = () => {
      header.classList.toggle('is-scrolled', window.scrollY > 36);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  /* ------------------------------------------------------------------------
     2. Mobile Fullscreen Drawer
     ------------------------------------------------------------------------ */
  const navToggle = document.querySelector('[data-nav-toggle]');
  const mobileDrawer = document.querySelector('[data-mobile-drawer]');

  if (navToggle && mobileDrawer) {
    const setDrawer = (open) => {
      navToggle.classList.toggle('is-open', open);
      mobileDrawer.classList.toggle('is-open', open);
      navToggle.setAttribute('aria-expanded', String(open));
      mobileDrawer.setAttribute('aria-hidden', String(!open));
      document.body.style.overflow = open ? 'hidden' : '';
    };

    navToggle.addEventListener('click', () => {
      setDrawer(!mobileDrawer.classList.contains('is-open'));
    });

    mobileDrawer.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => setDrawer(false));
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && mobileDrawer.classList.contains('is-open')) {
        setDrawer(false);
      }
    });

    window.addEventListener('resize', () => {
      if (window.innerWidth >= 992 && mobileDrawer.classList.contains('is-open')) {
        setDrawer(false);
      }
    });
  }

  /* ------------------------------------------------------------------------
     3. Staggered Scroll Reveal (IntersectionObserver)
     ------------------------------------------------------------------------ */
  const revealEls = document.querySelectorAll('[data-reveal]');
  if (revealEls.length > 0) {
    if ('IntersectionObserver' in window && !prefersReducedMotion) {
      const observer = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              const delay = entry.target.getAttribute('data-delay');
              if (delay) {
                entry.target.style.transitionDelay = delay + 'ms';
              }
              entry.target.classList.add('is-visible');
              observer.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.08, rootMargin: '0px 0px -30px 0px' }
      );
      revealEls.forEach((el) => observer.observe(el));
    } else {
      revealEls.forEach((el) => el.classList.add('is-visible'));
    }
  }

  /* ------------------------------------------------------------------------
     4. Subtle Editorial Scroll Parallax ([data-parallax])
     ------------------------------------------------------------------------ */
  const parallaxEls = Array.from(document.querySelectorAll('[data-parallax]'));
  if (parallaxEls.length > 0 && !prefersReducedMotion) {
    let ticking = false;
    const updateParallax = () => {
      ticking = false;
      const vh = window.innerHeight;
      parallaxEls.forEach((el) => {
        const speed = parseFloat(el.getAttribute('data-parallax')) || 0.08;
        const rect = el.getBoundingClientRect();
        if (rect.bottom < -100 || rect.top > vh + 100) return;
        const offset = (rect.top + rect.height / 2 - vh / 2) * speed;
        el.style.transform = `translate3d(0, ${offset.toFixed(1)}px, 0)`;
      });
    };
    window.addEventListener(
      'scroll',
      () => {
        if (!ticking) {
          window.requestAnimationFrame(updateParallax);
          ticking = true;
        }
      },
      { passive: true }
    );
  }

  /* ------------------------------------------------------------------------
     5. Menu Folio Category Tabs (menu.html)
     ------------------------------------------------------------------------ */
  const menuTabs = document.querySelectorAll('[data-menu-tab]');
  const menuPanels = document.querySelectorAll('[data-menu-panel]');
  const menuAnchor = document.getElementById('menu-folio');

  if (menuTabs.length > 0 && menuPanels.length > 0) {
    const activateTab = (filter, shouldScroll) => {
      menuTabs.forEach((tab) => {
        const active = tab.getAttribute('data-menu-tab') === filter;
        tab.classList.toggle('is-active', active);
        tab.setAttribute('aria-selected', String(active));
      });

      menuPanels.forEach((panel) => {
        const category = panel.getAttribute('data-menu-panel');
        const show = filter === 'all' ? category !== 'printed' : category === filter;
        panel.classList.toggle('is-hidden', !show);
      });

      if (shouldScroll && menuAnchor) {
        const top = menuAnchor.getBoundingClientRect().top + window.scrollY - 150;
        if (window.scrollY > top) {
          window.scrollTo({ top: Math.max(0, top), behavior: 'smooth' });
        }
      }
    };

    menuTabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        activateTab(tab.getAttribute('data-menu-tab'), true);
      });
    });
  }

  /* ------------------------------------------------------------------------
     6. Dark Luxury Image Lightbox
     ------------------------------------------------------------------------ */
  const lightboxTriggers = Array.from(document.querySelectorAll('[data-lightbox]'));
  if (lightboxTriggers.length > 0) {
    const lb = document.createElement('div');
    lb.className = 'lightbox';
    lb.setAttribute('role', 'dialog');
    lb.setAttribute('aria-modal', 'true');
    lb.setAttribute('aria-label', 'Billedvisning');
    lb.innerHTML = `
      <button type="button" class="lightbox__btn lightbox__close" aria-label="Luk">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 6L6 18M6 6l12 12"/></svg>
      </button>
      <button type="button" class="lightbox__btn lightbox__prev" aria-label="Forrige">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
      </button>
      <figure class="lightbox__figure">
        <img class="lightbox__img" src="" alt="">
        <figcaption class="lightbox__caption"></figcaption>
      </figure>
      <button type="button" class="lightbox__btn lightbox__next" aria-label="Næste">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
      </button>
    `;
    document.body.appendChild(lb);

    const lbImg = lb.querySelector('.lightbox__img');
    const lbCaption = lb.querySelector('.lightbox__caption');
    const btnClose = lb.querySelector('.lightbox__close');
    const btnPrev = lb.querySelector('.lightbox__prev');
    const btnNext = lb.querySelector('.lightbox__next');

    let currentGroup = [];
    let currentIndex = 0;

    const render = () => {
      const item = currentGroup[currentIndex];
      if (!item) return;
      lbImg.src = item.src;
      lbImg.alt = item.caption || 'Sàigòner Bistro';
      lbCaption.textContent = item.caption || '';
      const hasMultiple = currentGroup.length > 1;
      btnPrev.style.display = hasMultiple ? 'inline-flex' : 'none';
      btnNext.style.display = hasMultiple ? 'inline-flex' : 'none';
    };

    const openLightbox = (trigger) => {
      const groupName = trigger.getAttribute('data-lightbox') || 'default';
      const groupNodes = lightboxTriggers.filter(
        (el) => (el.getAttribute('data-lightbox') || 'default') === groupName
      );
      currentGroup = groupNodes.map((el) => {
        const img = el.tagName === 'IMG' ? el : el.querySelector('img');
        return {
          src: el.getAttribute('data-lightbox-src') || (img ? img.getAttribute('src') : ''),
          caption: el.getAttribute('data-caption') || (img ? img.getAttribute('alt') : ''),
        };
      });
      currentIndex = Math.max(0, groupNodes.indexOf(trigger));
      render();
      lb.classList.add('is-open');
      document.body.style.overflow = 'hidden';
      btnClose.focus();
    };

    const closeLightbox = () => {
      lb.classList.remove('is-open');
      document.body.style.overflow = '';
    };

    const step = (delta) => {
      if (currentGroup.length <= 1) return;
      currentIndex = (currentIndex + delta + currentGroup.length) % currentGroup.length;
      render();
    };

    lightboxTriggers.forEach((trigger) => {
      trigger.setAttribute('tabindex', '0');
      trigger.addEventListener('click', () => openLightbox(trigger));
      trigger.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          openLightbox(trigger);
        }
      });
    });

    btnClose.addEventListener('click', closeLightbox);
    btnPrev.addEventListener('click', () => step(-1));
    btnNext.addEventListener('click', () => step(1));
    lb.addEventListener('click', (e) => {
      if (e.target === lb) closeLightbox();
    });

    document.addEventListener('keydown', (e) => {
      if (!lb.classList.contains('is-open')) return;
      if (e.key === 'Escape') closeLightbox();
      if (e.key === 'ArrowLeft') step(-1);
      if (e.key === 'ArrowRight') step(1);
    });
  }
  /* ------------------------------------------------------------------------
     7. Smooth Infinite Horizontal Reviews Carousel
     ------------------------------------------------------------------------ */
  const reviewCarousel = document.querySelector('[data-review-carousel]');
  if (reviewCarousel) {
    const stage = reviewCarousel.querySelector('[data-review-stage]');
    const track = reviewCarousel.querySelector('[data-review-track]');
    const originalSlides = Array.from(track.querySelectorAll('[data-review-slide]'));
    const dots = Array.from(reviewCarousel.querySelectorAll('[data-review-dot]'));
    const btnPrev = reviewCarousel.querySelector('[data-review-prev]');
    const btnNext = reviewCarousel.querySelector('[data-review-next]');

    const realCount = originalSlides.length;
    const CLONES = 2;

    if (stage && track && realCount > 0) {
      // Prepend clones of the last 2 slides & append clones of the first 2 slides for seamless infinite glide
      for (let i = 1; i <= CLONES; i++) {
        const clone = originalSlides[realCount - i].cloneNode(true);
        clone.classList.remove('is-active', 'is-prev', 'is-next');
        clone.setAttribute('aria-hidden', 'true');
        track.insertBefore(clone, track.firstChild);
      }
      for (let i = 0; i < CLONES; i++) {
        const clone = originalSlides[i].cloneNode(true);
        clone.classList.remove('is-active', 'is-prev', 'is-next');
        clone.setAttribute('aria-hidden', 'true');
        track.appendChild(clone);
      }

      const allSlides = Array.from(track.querySelectorAll('.review-card'));
      let trackIdx = CLONES;
      let isAnimating = false;
      let unlockTimer = null;

      const getRealIdx = (idx) => (((idx - CLONES) % realCount) + realCount) % realCount;

      const positionTrack = (idx, instant) => {
        if (instant) {
          track.style.transition = 'none';
          allSlides.forEach((s) => { s.style.transition = 'none'; });
        }

        const activeSlide = allSlides[idx];
        const stageCenter = stage.clientWidth / 2;
        const slideCenter = activeSlide.offsetLeft + activeSlide.offsetWidth / 2;
        const offset = stageCenter - slideCenter;

        track.style.transform = `translate3d(${offset.toFixed(1)}px, 0, 0)`;

        allSlides.forEach((slide, i) => {
          slide.classList.toggle('is-active', i === idx);
        });

        const realIdx = getRealIdx(idx);
        dots.forEach((dot, i) => {
          dot.classList.toggle('is-active', i === realIdx);
        });

        if (instant) {
          void track.offsetWidth;
          track.style.transition = '';
          allSlides.forEach((s) => { s.style.transition = ''; });
        }
      };

      const finishTransition = () => {
        clearTimeout(unlockTimer);
        isAnimating = false;
        if (trackIdx < CLONES) {
          trackIdx += realCount;
          positionTrack(trackIdx, true);
        } else if (trackIdx >= CLONES + realCount) {
          trackIdx -= realCount;
          positionTrack(trackIdx, true);
        }
      };

      const goTo = (nextTrackIdx) => {
        if (nextTrackIdx === trackIdx) return;
        // If user clicks again mid-animation near a clone boundary, normalize seamlessly first
        if (nextTrackIdx < 1) {
          trackIdx += realCount;
          nextTrackIdx += realCount;
          positionTrack(trackIdx, true);
        } else if (nextTrackIdx > CLONES + realCount) {
          trackIdx -= realCount;
          nextTrackIdx -= realCount;
          positionTrack(trackIdx, true);
        }
        isAnimating = true;
        trackIdx = nextTrackIdx;
        positionTrack(trackIdx, false);
        clearTimeout(unlockTimer);
        unlockTimer = setTimeout(finishTransition, 880);
      };

      track.addEventListener('transitionend', (e) => {
        if (e.target === track && e.propertyName === 'transform') {
          finishTransition();
        }
      });

      // Right button (>): slide right-to-left (right card glides into center)
      if (btnNext) {
        btnNext.addEventListener('click', () => goTo(trackIdx + 1));
      }

      // Left button (<): slide left-to-right (left card glides into center)
      if (btnPrev) {
        btnPrev.addEventListener('click', () => goTo(trackIdx - 1));
      }

      dots.forEach((dot, i) => {
        dot.addEventListener('click', () => goTo(CLONES + i));
      });

      allSlides.forEach((slide, i) => {
        slide.addEventListener('click', () => {
          if (i !== trackIdx) goTo(i);
        });
      });

      // Touch swipe support (follows finger direction)
      let touchStartX = 0;
      stage.addEventListener('touchstart', (e) => {
        touchStartX = e.changedTouches[0].clientX;
      }, { passive: true });
      stage.addEventListener('touchend', (e) => {
        const dx = e.changedTouches[0].clientX - touchStartX;
        if (Math.abs(dx) > 45) {
          goTo(dx > 0 ? trackIdx - 1 : trackIdx + 1);
        }
      }, { passive: true });

      window.addEventListener('resize', () => positionTrack(trackIdx, true));
      positionTrack(trackIdx, true);
    }
  }

  /* ------------------------------------------------------------------------
     8. Single-Row Bento Carousel (Menu Page - Back & Forth at Ends)
     ------------------------------------------------------------------------ */
  const bentoCarousel = document.querySelector('[data-bento-carousel]');
  if (bentoCarousel) {
    const stage = bentoCarousel.querySelector('[data-bento-stage]');
    const track = bentoCarousel.querySelector('[data-bento-track]');
    const slides = Array.from(track.querySelectorAll('[data-bento-slide]'));
    const btnPrev = bentoCarousel.querySelector('[data-bento-prev]');
    const btnNext = bentoCarousel.querySelector('[data-bento-next]');

    if (stage && track && slides.length > 0) {
      let currentIndex = 0;

      const getMaxIndex = () => {
        const cardWidth = slides[0]?.offsetWidth || 1;
        const visibleCount = Math.max(1, Math.round(stage.clientWidth / cardWidth));
        return Math.max(0, slides.length - visibleCount);
      };

      const updateNavVisibility = () => {
        const show = getMaxIndex() > 0;
        if (btnPrev) btnPrev.style.display = show ? 'inline-flex' : 'none';
        if (btnNext) btnNext.style.display = show ? 'inline-flex' : 'none';
      };

      const positionTrack = (idx, instant) => {
        const maxIndex = getMaxIndex();
        currentIndex = Math.max(0, Math.min(idx, maxIndex));

        if (instant) {
          track.style.transition = 'none';
        }

        const targetSlide = slides[currentIndex];
        const offset = targetSlide ? -targetSlide.offsetLeft : 0;
        track.style.transform = `translate3d(${offset.toFixed(1)}px, 0, 0)`;

        if (instant) {
          void track.offsetWidth;
          track.style.transition = '';
        }
      };

      if (btnNext) {
        btnNext.addEventListener('click', () => {
          const maxIndex = getMaxIndex();
          if (maxIndex <= 0) return;
          const nextIdx = currentIndex >= maxIndex ? 0 : currentIndex + 1;
          positionTrack(nextIdx, false);
        });
      }

      if (btnPrev) {
        btnPrev.addEventListener('click', () => {
          const maxIndex = getMaxIndex();
          if (maxIndex <= 0) return;
          const prevIdx = currentIndex <= 0 ? maxIndex : currentIndex - 1;
          positionTrack(prevIdx, false);
        });
      }

      let touchStartX = 0;
      stage.addEventListener('touchstart', (e) => {
        touchStartX = e.changedTouches[0].clientX;
      }, { passive: true });
      stage.addEventListener('touchend', (e) => {
        const dx = e.changedTouches[0].clientX - touchStartX;
        if (Math.abs(dx) > 45) {
          const maxIndex = getMaxIndex();
          if (maxIndex <= 0) return;
          if (dx > 0) {
            positionTrack(currentIndex <= 0 ? maxIndex : currentIndex - 1, false);
          } else {
            positionTrack(currentIndex >= maxIndex ? 0 : currentIndex + 1, false);
          }
        }
      }, { passive: true });

      window.addEventListener('resize', () => {
        updateNavVisibility();
        positionTrack(currentIndex, true);
      });

      updateNavVisibility();
      positionTrack(0, true);
    }
  }
})();
