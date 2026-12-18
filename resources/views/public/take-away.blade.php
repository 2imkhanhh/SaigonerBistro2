@extends('layouts.public')

@section('title', $blocks->get('seo')?->title ?? 'TAKE AWAY - Saigoner Bistro')
@section('meta_description', $blocks->get('seo')?->subtitle ?? 'Velkommen til Saigoner Bistro Take Away.')

@section('content')
    @php
      $hero = $blocks->get('hero');
      $steps = $blocks->get('steps');
      $pickup = $blocks->get('pickup');
    @endphp

    <!-- Cinematic Hero -->
    <section class="hero hero--sub">
      <div class="hero__media">
        <img src="{{ $hero?->image_url ?? asset('assets/images/dishes/tapas-spread.jpg') }}" alt="Saigoner Bistro Take Away retter" class="hero__bg">
        <div class="hero__scrim"></div>
      </div>
      <div class="container hero__grid">
        <div class="hero__content">
          <h1 class="hero__title" style="margin-bottom:0;">{!! $hero?->title ?? 'Velkommen til vores <span class="text-gold">Take Away</span>' !!}</h1>
        </div>
      </div>
    </section>

    <!-- Editorial 3-Step Strip -->
    <section class="section section--glow">
      <div class="container">
        <div class="section-header" data-reveal>
          <h2>{{ $steps?->title ?? 'BESTIL - AFHENT - ENJOY' }}</h2>
        </div>

        <div class="step-strip" data-reveal>
          @foreach(($steps?->meta['items'] ?? []) as $step)
          <div class="step-col">
            <div class="step-col__num">{{ $step['num'] }}</div>
            <h3 class="step-col__title">{{ $step['title'] }}</h3>
            <p>{{ $step['desc'] }}</p>
          </div>
          @endforeach
        </div>
      </div>
    </section>

    <!-- Pickup & Kitchen Hours -->
    <section class="section section--obsidian">
      <div class="container">
        <div class="row g-5 align-items-center">
          <div class="col-lg-6" data-reveal>
            <div class="editorial-stack__frame">
              <img src="{{ $pickup?->image_url ?? asset('assets/images/dishes/pho-bo.jpg') }}" alt="Autentisk Phở bò klar til take away"
                class="editorial-stack__main" style="aspect-ratio:4/3;">
            </div>
          </div>

          <div class="col-lg-6" data-reveal data-delay="120">
            <div class="contact-ledger">
              <h2 style="margin-bottom:14px;">{{ $pickup?->title ?? 'Klar til afhentning' }}</h2>
              <p><strong style="color:var(--ink);">{{ $settings['address_street'] ?? 'Øster Farimagsgade 12' }}</strong>, {{ $settings['address_city'] ?? '2100 – København Ø' }}</p>
              <p>{{ $pickup?->subtitle ?? 'Har du spørgsmål til allergener eller særlige ønsker? Ring til os på' }} <a href="{{ $settings['phone_href'] ?? 'tel:+4541142100' }}"
                  class="text-gold" style="font-weight:600;">{{ $settings['phone'] ?? '+45 4114 2100' }}</a>.</p>

              <table class="hours-table" aria-label="Åbningstider for Take Away">
                <tbody>
                  @foreach($summaryHours as $hour)
                  <tr class="{{ $hour->is_closed ? 'is-closed' : '' }}">
                    <td>{{ $hour->group_label ?? $hour->day_label }}</td>
                    <td>{{ $hour->group_hours_text ?? $hour->hours_text }}</td>
                  </tr>
                  @endforeach
                </tbody>
              </table>

              <div class="kitchen-note">{{ $settings['kitchen_note'] ?? 'Køkkenet lukker 21 og søndag 15.00' }}</div>

              <div class="btn-row">
                <a href="{{ $settings['takeaway_url'] ?? '#' }}"
                  class="btn-lux btn-lux--crimson" target="_blank" rel="noopener noreferrer">Bestil nu</a>
                <a href="{{ route('kontakt') }}" class="btn-lux btn-lux--gold">Find vej</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
@endsection
