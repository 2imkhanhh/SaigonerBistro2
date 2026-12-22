@extends('layouts.public')

@section('title', $blocks->get('seo')?->title ?? 'KONTAKT - Saigoner Bistro')
@section('meta_description', $blocks->get('seo')?->subtitle ?? 'Find Saigoner Bistro på Øster Farimagsgade 12, 2100 København Ø.')

@section('content')
    @php
      $hero = $blocks->get('hero');
      $press = $blocks->get('press_article');
    @endphp

    <!-- Dark Atmospheric Hero -->
    <section class="hero hero--sub">
      <div class="hero__media">
        <img src="{{ $hero?->image_url ?? asset('assets/images/bistro/dining-sconces.jpg') }}"
          alt="Stemningsfulde borde med varm belysning hos Saigoner Bistro" class="hero__bg"
          style="object-position: center 88%;">
        <div class="hero__scrim"></div>
      </div>
      <div class="container hero__grid">
        <div class="hero__content">
          <h1 class="hero__title">{!! $hero?->title ?? 'Book dit bord <span class="text-gold">i dag</span>' !!}</h1>
          <p class="hero__subtitle">{{ $hero?->subtitle }}</p>
          <div class="btn-row btn-row--center">
            <a href="{{ $settings['booking_url'] ?? '#' }}"
              class="btn-lux btn-lux--crimson" target="_blank" rel="noopener noreferrer">Book bord</a>
            <a href="{{ $settings['phone_href'] ?? 'tel:+4541142100' }}" class="btn-lux btn-lux--gold">{{ $settings['phone'] ?? '+45 4114 2100' }}</a>
          </div>
        </div>
      </div>
    </section>

    <!-- Find os her + Dark-Styled Map -->
    <section class="section section--glow">
      <div class="container">
        <div class="row g-4 align-items-stretch">
          <div class="col-lg-5" data-reveal>
            <div class="contact-ledger">
              <h2 style="margin-bottom:20px;">Find os her</h2>

              <div class="contact-item">
                <span class="contact-item__icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24">
                    <path d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11z" />
                    <circle cx="12" cy="10" r="2.5" />
                  </svg>
                </span>
                <div>
                  <strong style="display:block; color:var(--ink);">{{ $settings['address_street'] ?? 'Øster Farimagsgade 12' }}</strong>
                  <span>{{ $settings['address_city'] ?? '2100 – København Ø' }}</span>
                </div>
              </div>

              <div class="contact-item">
                <span class="contact-item__icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24">
                    <path
                      d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3.1-8.7A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.8.7a2 2 0 0 1 1.8 2.1z" />
                  </svg>
                </span>
                <div><a href="{{ $settings['phone_href'] ?? 'tel:+4541142100' }}" style="font-weight:600; color:var(--ink);">{{ $settings['phone'] ?? '+45 4114 2100' }}</a></div>
              </div>

              <div class="contact-item" style="border-bottom:none;">
                <span class="contact-item__icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24">
                    <rect x="3" y="5" width="18" height="14" rx="2" />
                    <path d="M3 7l9 6 9-6" />
                  </svg>
                </span>
                <div><a href="mailto:{{ $settings['email'] ?? 'contact@saigonerbistro.dk' }}"
                    style="font-weight:600; color:var(--ink);">{{ $settings['email'] ?? 'contact@saigonerbistro.dk' }}</a></div>
              </div>

              <h3 class="text-gold" style="margin-top:24px; margin-bottom:8px;">Åbningstider</h3>
              <table class="hours-table" aria-label="Åbningstider">
                <tbody>
                  @foreach($openingHours as $hour)
                  <tr class="{{ $hour->is_closed ? 'is-closed' : '' }}">
                    <td>{{ $hour->day_label }}</td>
                    <td>{{ $hour->hours_text }}</td>
                  </tr>
                  @endforeach
                </tbody>
              </table>

              <div class="kitchen-note">{{ $settings['kitchen_note'] ?? 'Køkkenet lukker 21 og søndag 15.00' }}</div>

              <div class="btn-row">
                <a href="{{ $settings['google_maps_url'] ?? '#' }}"
                  class="btn-lux btn-lux--crimson" target="_blank" rel="noopener noreferrer">Google Maps</a>
              </div>

              <a href="{{ $settings['smiley_url'] ?? '#' }}" class="smiley-link"
                target="_blank" rel="noopener noreferrer" aria-label="Se Fødevarestyrelsens Kontrolrapport">
                <img src="{{ asset('assets/images/brand/smiley.png') }}" alt="Fødevarestyrelsens Smiley rapport">
                <div>
                  <strong class="font-display text-gold"
                    style="display:block; font-size:1.35rem; letter-spacing:0.08em;">Kontrolrapport</strong>
                  <span style="font-size:0.84rem; color:var(--ink-muted);">Fødevarestyrelsen &middot;
                    findsmiley.dk</span>
                </div>
              </a>
            </div>
          </div>

          <div class="col-lg-7" data-reveal data-delay="120">
            <div class="map-obsidian">
              <iframe title="Kort over Sàigòner Bistro, Øster Farimagsgade 12, 2100 København Ø"
                src="{{ $settings['google_maps_embed_url'] ?? '' }}"
                loading="lazy" referrerpolicy="no-referrer-when-downgrade">
              </iframe>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Magazine Press Feature: LÆS MERE OM OS … -->
    <section class="section section--obsidian section--crimson-glow">
      <div class="container">
        <div class="section-header" data-reveal>
          <h2>{{ $press?->title ?? 'LÆS MERE OM OS' }}</h2>
        </div>

        <div class="row g-5 align-items-start">
          <div class="col-lg-7" data-reveal>
            <article class="press-editorial">
              <div class="press-byline">
                <span>Skrevet af <strong style="color:var(--ink);">{{ $press?->meta['author'] ?? 'André Bentsen' }}</strong></span>
                <a href="mailto:{{ $press?->meta['author_email'] ?? 'andre@osterbroliv.dk' }}" class="text-gold">{{ $press?->meta['author_email'] ?? 'andre@osterbroliv.dk' }}</a>
              </div>

              @if(!empty($press?->meta['sections']))
                @foreach($press->meta['sections'] as $sec)
                  @if(($sec['type'] ?? 'paragraph') === 'heading')
                    <h3>{{ $sec['text'] ?? '' }}</h3>
                  @elseif(($sec['type'] ?? 'paragraph') === 'quote')
                    <blockquote class="press-pullquote">{!! nl2br(e($sec['text'] ?? '')) !!}</blockquote>
                  @elseif(($sec['type'] ?? 'paragraph') === 'highlight')
                    <p><strong style="color:var(--gold-bright);">{{ $sec['text'] ?? '' }}</strong></p>
                  @else
                    <p>{{ $sec['text'] ?? '' }}</p>
                  @endif
                @endforeach
              @else
                {!! $press?->body !!}
              @endif
            </article>
          </div>

          <div class="col-lg-5" data-reveal data-delay="140">
            @foreach($pressPhotos as $photo)
            <div class="press-media-card" data-lightbox="press-photos"
              data-caption="{{ $photo->caption ?? $photo->title }}">
              <img src="{{ $photo->image_url }}" alt="{{ $photo->alt_text ?? $photo->title }}">
            </div>
            @endforeach
          </div>
        </div>
      </div>
    </section>
@endsection
