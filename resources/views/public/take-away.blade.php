@extends('layouts.public')

@section('title', 'TAKE AWAY - Saigoner Bistro')
@section('meta_description', 'Velkommen til Saigoner Bistro Take Away. Bestil - Afhent - Enjoy autentiske vietnamesiske retter på Øster Farimagsgade 12, København Ø.')

@section('content')
    <!-- Cinematic Hero -->
    <section class="hero hero--sub">
      <div class="hero__media">
        <img src="{{ asset('assets/images/dishes/tapas-spread.jpg') }}" alt="Saigoner Bistro Take Away retter" class="hero__bg">
        <div class="hero__scrim"></div>
      </div>
      <div class="container hero__grid">
        <div class="hero__content">
          <h1 class="hero__title" style="margin-bottom:0;">Velkommen til vores <span class="text-gold">Take Away</span>
          </h1>
        </div>
      </div>
    </section>

    <!-- Editorial 3-Step Strip -->
    <section class="section section--glow">
      <div class="container">
        <div class="section-header" data-reveal>
          <h2>BESTIL - AFHENT - ENJOY</h2>
        </div>

        <div class="step-strip" data-reveal>
          <div class="step-col">
            <div class="step-col__num">01</div>
            <h3 class="step-col__title">Bestil</h3>
            <p>Vælg dine vietnamesiske favoritter online direkte via vores bestillingssystem – tilberedt fra bunden med
              friske råvarer.</p>
          </div>
          <div class="step-col">
            <div class="step-col__num">02</div>
            <h3 class="step-col__title">Afhent</h3>
            <p>Afhent din varme bestilling hos os ved kartoffelrækkerne på Øster Farimagsgade 12, 2100 København Ø.</p>
          </div>
          <div class="step-col">
            <div class="step-col__num">03</div>
            <h3 class="step-col__title">Enjoy</h3>
            <p>Nyd Saigons autentiske smage derhjemme i hyggelige rammer - Velbekomme &amp; Xin chao!</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Pickup & Kitchen Hours -->
    <section class="section section--obsidian">
      <div class="container">
        <div class="row g-5 align-items-center">
          <div class="col-lg-6" data-reveal>
            <div class="editorial-stack__frame">
              <img src="{{ asset('assets/images/dishes/pho-bo.jpg') }}" alt="Autentisk Phở bò klar til take away"
                class="editorial-stack__main" style="aspect-ratio:4/3;">
            </div>
          </div>

          <div class="col-lg-6" data-reveal data-delay="120">
            <div class="contact-ledger">
              <h2 style="margin-bottom:14px;">Klar til afhentning</h2>
              <p><strong style="color:var(--ink);">Øster Farimagsgade 12</strong>, 2100 – København Ø</p>
              <p>Har du spørgsmål til allergener eller særlige ønsker? Ring til os på <a href="tel:+4541142100"
                  class="text-gold" style="font-weight:600;">+45 4114 2100</a>.</p>

              <table class="hours-table" aria-label="Åbningstider for Take Away">
                <tbody>
                  <tr class="is-closed">
                    <td>Mandag</td>
                    <td>lukket</td>
                  </tr>
                  <tr>
                    <td>Tirsdag - Torsdag</td>
                    <td>17:00 - 21:30</td>
                  </tr>
                  <tr>
                    <td>Fredag - Lørdag</td>
                    <td>17:00 - 23:00</td>
                  </tr>
                  <tr>
                    <td>Søndag</td>
                    <td>12:00 - 15:30</td>
                  </tr>
                </tbody>
              </table>

              <div class="kitchen-note">Køkkenet lukker 21 og søndag 15.00</div>

              <div class="btn-row">
                <a href="https://ws.ditbetalingssystem.dk/takeaway/order/1700002963a49da13542e0726b7bb758,c4ca4238a0b923820dcc509a6f75849b"
                  class="btn-lux btn-lux--crimson" target="_blank" rel="noopener noreferrer">Bestil nu</a>
                <a href="{{ route('kontakt') }}" class="btn-lux btn-lux--gold">Find vej</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
@endsection

