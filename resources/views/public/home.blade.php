@extends('layouts.public')

@section('title', $blocks->get('seo')?->title ?? 'Saigoner Bistro - Vietnamesisk Fine Dining & Tapas i København Ø')
@section('meta_description', $blocks->get('seo')?->subtitle ?? 'Oplev Saigons farverige smage i hjertet af København.')

@section('content')
    @php
      $hero = $blocks->get('hero');
      $omOs = $blocks->get('om_os');
      $chef = $blocks->get('chef_quote');
      $values = $blocks->get('saigoner_values');
      $galleryHeader = $blocks->get('gallery_header');
      $cta = $blocks->get('cta_finale');
      $spotlightImg = $hero?->meta['spotlight_image'] ?? 'assets/images/dishes/grilled-scallop.jpg';
      $spotlightUrl = str_starts_with($spotlightImg, 'assets/') ? asset($spotlightImg) : asset('storage/' . $spotlightImg);
    @endphp

    <!-- Cinematic Asymmetric Hero -->
    <section class="hero">
      <div class="hero__media">
        <img src="{{ $hero?->image_url ?? asset('assets/images/bistro/dining-evening.jpg') }}" alt="Stemningsfuldt aftendækket bord hos Saigoner Bistro"
          class="hero__bg">
        <div class="hero__scrim"></div>
      </div>

      <div class="container hero__grid">
        <div class="row g-5 align-items-end">
          <div class="col-lg-7">
            <h1 class="hero__title">{!! $hero?->title ?? 'Oplev <span class="text-gold">Saigons</span> farverige smage i hjertet af København' !!}</h1>
            <p class="hero__subtitle">{{ $hero?->subtitle }}</p>
            <div class="btn-row">
              <a href="{{ $settings['booking_url'] ?? '#' }}"
                class="btn-lux btn-lux--crimson" target="_blank" rel="noopener noreferrer">Book bord</a>
              <a href="{{ route('menu') }}" class="btn-lux btn-lux--gold">Se menukort</a>
            </div>
          </div>

          <div class="col-lg-5">
            <aside class="hero-spotlight" aria-label="Aftenens menuer">
              <div class="hero-spotlight__img-wrap">
                <img src="{{ $spotlightUrl }}"
                  alt="Grillet kammusling med forårsløg og chilisalsa">
              </div>
              @foreach(($hero?->meta['spotlight_items'] ?? []) as $spotItem)
              <div class="hero-spotlight__row">
                <span class="hero-spotlight__name">{{ $spotItem['name'] }}</span>
                <span class="hero-spotlight__price">{{ $spotItem['price'] }}</span>
              </div>
              @endforeach
              <a href="{{ route('menu') }}" class="hero-spotlight__cta">
                <span>Udforsk hele menukortet</span>
                <span aria-hidden="true">&rarr;</span>
              </a>
            </aside>
          </div>
        </div>
      </div>
    </section>

    <!-- Asymmetric Editorial Story ("Om Os") -->
    <section class="section section--glow section--crimson-glow" id="om-os">
      <div class="ghost-word" style="top:36px; right:-40px;" aria-hidden="true">XIN CHAO</div>
      <div class="container">
        <div class="row g-5 align-items-center">
          <div class="col-lg-5" data-reveal>
            <div class="editorial-stack__frame">
              <img src="{{ $omOs?->image_url ?? asset('assets/images/bistro/dining-daylight.jpg') }}"
                alt="Lyst spiselokale med mørke borde hos Saigoner Bistro" class="editorial-stack__main">
            </div>
          </div>

          <div class="col-lg-7" data-reveal data-delay="120">
            <div class="story-copy">
              <h2 style="margin-bottom:1.1rem;">{{ $omOs?->title }}</h2>
              @foreach(preg_split("/\r\n|\n\n|\r/", trim($omOs?->body ?? '')) as $idx => $paragraph)
                @if(trim($paragraph) !== '')
                  <p @if($idx === 0) class="story-dropcap" @endif>{{ trim($paragraph) }}</p>
                @endif
              @endforeach
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Full-Bleed Chef Portrait Feature -->
    <section class="chef-stage">
      <div class="row g-0 align-items-stretch">
        <div class="col-lg-6" data-reveal>
          <div class="chef-stage__media">
            <img src="{{ $chef?->image_url ?? asset('assets/images/bistro/chef-bar.jpg') }}"
              alt="Køkkenchef Son Pham bag cocktailbaren hos Saigoner Bistro">
          </div>
        </div>
        <div class="col-lg-6" data-reveal data-delay="120">
          <div class="chef-stage__content">
            <div class="chef-quote-mark" aria-hidden="true">“</div>
            <blockquote class="chef-quote">{{ $chef?->body }}</blockquote>
            <div class="chef-author">{{ $chef?->title }}</div>
          </div>
        </div>
      </div>
    </section>

    <!-- Interactive Editorial Ledger ("En Saigoner helt ind til hjertet!") -->
    <section class="section section--glow" id="saigoner-aand">
      <div class="container" style="position:relative; z-index:1;">
        <div class="section-header" data-reveal>
          <h2 style="margin-bottom:1rem;">{{ $values?->title ?? 'En Saigoner helt ind til hjertet!' }}</h2>
        </div>

        <div class="spirit-ledger" data-reveal>
          @foreach(($values?->meta['items'] ?? []) as $val)
          <article class="spirit-row">
            <div class="spirit-row__num">{{ $val['num'] }}</div>
            <h3 class="spirit-row__title">{{ $val['title'] }}</h3>
            <p class="spirit-row__desc">{{ $val['desc'] }}</p>
          </article>
          @endforeach
        </div>
      </div>
    </section>

    <!-- Asymmetric Fine-Dining Bento Gallery -->
    <section class="section section--obsidian">
      <div class="container">
        <div class="row g-4 align-items-end mb-5" data-reveal>
          <div class="col-lg-7">
            <h2>{{ $galleryHeader?->title ?? 'Kontraster på tallerken og i glas' }}</h2>
          </div>
          <div class="col-lg-5" style="text-align:right;">
            <a href="{{ route('menu') }}" class="btn-lux btn-lux--gold btn-lux--sm">Udforsk hele menukortet &rarr;</a>
          </div>
        </div>

        <div class="bento-gallery" data-reveal>
          @foreach($galleryItems as $item)
          <div class="bento-card {{ $item->card_size === 'feature' ? 'bento-card--feature' : 'bento-card--portrait' }}" data-lightbox="home-gallery"
            data-caption="{{ $item->caption ?? $item->title }}">
            <img src="{{ $item->image_url }}" alt="{{ $item->alt_text ?? $item->title }}" loading="lazy">
            <div class="bento-card__meta">
              <div class="bento-card__title">{{ $item->title }}</div>
            </div>
          </div>
          @endforeach
        </div>
      </div>
    </section>

    <!-- Guest Reviews Carousel (3-Card Center Mode) -->
    @if($reviews->isNotEmpty())
    <section class="section">
      <div class="container">
        <div class="section-header" data-reveal>
          <h2>{{ $galleryHeader?->subtitle ?? 'Hvad vores gæster siger' }}</h2>
        </div>

        <div class="review-carousel" data-review-carousel data-reveal>
          <button type="button" class="review-nav review-nav--prev" data-review-prev aria-label="Forrige anmeldelse">
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <path d="M15 18l-6-6 6-6" />
            </svg>
          </button>

          <div class="review-stage" data-review-stage>
            <div class="review-track" data-review-track>
              @foreach($reviews as $idx => $review)
              <article class="review-card {{ $idx === 0 ? 'is-active' : ($idx === 1 ? 'is-next' : ($idx === $reviews->count() - 1 ? 'is-prev' : '')) }}" data-review-slide="{{ $idx }}">
                <div class="review-stars" aria-label="{{ $review->rating }} ud af 5 stjerner">
                  @for($s = 0; $s < $review->rating; $s++)
                  <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.86L12 17.77 5.82 21 7 14.14 2 9.27l7.1-1.01L12 2z" />
                  </svg>
                  @endfor
                </div>
                <p class="review-card__text">{{ $review->content }}</p>
                <div class="review-person">
                  <div class="review-avatar" aria-hidden="true">{{ $review->avatar_initials }}</div>
                  <div>
                    <div class="review-person__name">{{ $review->author_name }}</div>
                  </div>
                </div>
              </article>
              @endforeach
            </div>
          </div>

          <button type="button" class="review-nav review-nav--next" data-review-next aria-label="Næste anmeldelse">
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <path d="M9 18l6-6-6-6" />
            </svg>
          </button>

          <div class="review-dots" data-review-dots role="tablist" aria-label="Vælg anmeldelse">
            @foreach($reviews as $idx => $review)
            <button type="button" class="review-dot {{ $idx === 0 ? 'is-active' : '' }}" data-review-dot="{{ $idx }}" aria-label="Anmeldelse {{ $idx + 1 }}"></button>
            @endforeach
          </div>
        </div>
      </div>
    </section>
    @endif

    <!-- Cinematic Reservation Finale -->
    <section class="cta-finale">
      <img src="{{ $cta?->image_url ?? asset('assets/images/dishes/tapas-spread.jpg') }}"
        alt="Udvalg af vietnamesiske tapasretter og vin hos Saigoner Bistro" class="cta-finale__bg">
      <div class="cta-finale__overlay"></div>
      <div class="container">
        <div class="cta-finale__inner" data-reveal>
          <h2 style="margin-bottom:2rem;">{{ $cta?->title }}</h2>
          <div class="btn-row btn-row--center">
            <a href="{{ route('menu') }}" class="btn-lux btn-lux--gold">Se menukort</a>
            <a href="{{ $settings['booking_url'] ?? '#' }}"
              class="btn-lux btn-lux--crimson" target="_blank" rel="noopener noreferrer">Book bord</a>
          </div>
        </div>
      </div>
    </section>
@endsection
