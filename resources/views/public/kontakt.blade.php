@extends('layouts.public')

@section('title', 'KONTAKT - Saigoner Bistro')
@section('meta_description', 'Find Saigoner Bistro på Øster Farimagsgade 12, 2100 København Ø. Se åbningstider, book bord og læs artiklen fra ØsterbroLIV.')

@section('content')
    <!-- Dark Atmospheric Hero -->
    <section class="hero hero--sub">
      <div class="hero__media">
        <img src="{{ asset('assets/images/bistro/dining-sconces.jpg') }}"
          alt="Stemningsfulde borde med varm belysning hos Saigoner Bistro" class="hero__bg"
          style="object-position: center 88%;">
        <div class="hero__scrim"></div>
      </div>
      <div class="container hero__grid">
        <div class="hero__content">
          <h1 class="hero__title">Book dit bord <span class="text-gold">i dag</span></h1>
          <p class="hero__subtitle">og lad dine smagsløg rejse til Saigon for en enkel aften i dejligt selskab,
            hyggelig atmosfære og smilende betjening.</p>
          <div class="btn-row btn-row--center">
            <a href="https://live.tebi.co/ecom/reservations/662376_9d857a9c17abefe701308232e953c8c048909cb44379c7cc7f8ed5cdf0fb355d"
              class="btn-lux btn-lux--crimson" target="_blank" rel="noopener noreferrer">Book bord</a>
            <a href="tel:+4541142100" class="btn-lux btn-lux--gold">+45 4114 2100</a>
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
                  <strong style="display:block; color:var(--ink);">Øster Farimagsgade 12</strong>
                  <span>2100 – København Ø</span>
                </div>
              </div>

              <div class="contact-item">
                <span class="contact-item__icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24">
                    <path
                      d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3.1-8.7A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.8.7a2 2 0 0 1 1.8 2.1z" />
                  </svg>
                </span>
                <div><a href="tel:+4541142100" style="font-weight:600; color:var(--ink);">+45 4114 2100</a></div>
              </div>

              <div class="contact-item" style="border-bottom:none;">
                <span class="contact-item__icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24">
                    <rect x="3" y="5" width="18" height="14" rx="2" />
                    <path d="M3 7l9 6 9-6" />
                  </svg>
                </span>
                <div><a href="mailto:contact@saigonerbistro.dk"
                    style="font-weight:600; color:var(--ink);">contact@saigonerbistro.dk</a></div>
              </div>

              <h3 class="text-gold" style="margin-top:24px; margin-bottom:8px;">Åbningstider</h3>
              <table class="hours-table" aria-label="Åbningstider">
                <tbody>
                  <tr class="is-closed">
                    <td>Mandag</td>
                    <td>lukket</td>
                  </tr>
                  <tr>
                    <td>Tirsdag</td>
                    <td>17:00 - 21:30</td>
                  </tr>
                  <tr>
                    <td>Onsdag</td>
                    <td>17:00 - 21:30</td>
                  </tr>
                  <tr>
                    <td>Torsdag</td>
                    <td>17:00 - 21:30</td>
                  </tr>
                  <tr>
                    <td>Fredag</td>
                    <td>17:00 - 23:00</td>
                  </tr>
                  <tr>
                    <td>Lørdag</td>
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
                <a href="https://www.google.com/maps/place/Sàigòner+Bistro/@55.6900826,12.5726586,17z/data=!3m1!4b1!4m16!1m9!4m8!1m0!1m6!1m2!1s0x4652537654a91f49:0x5698a485f201ae26!2sØster+Farimagsgade+12,+2100+København!2m2!1d12.5752335!2d55.6900826!3m5!1s0x4652537654a91f49:0x5698a485f201ae26!8m2!3d55.6900826!4d12.5752335!16s%2Fg%2F11lcq1kf8p?entry=ttu"
                  class="btn-lux btn-lux--crimson" target="_blank" rel="noopener noreferrer">Google Maps</a>
              </div>

              <a href="https://www.findsmiley.dk/Sider/KontrolRapport.aspx?Virk6086461" class="smiley-link"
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
                src="https://maps.google.com/maps?q=S%C3%A0ig%C3%B2ner%20Bistro,%20%C3%98ster%20Farimagsgade%2012,%202100%20K%C3%B8benhavn&t=&z=16&ie=UTF8&iwloc=&output=embed"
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
          <h2>LÆS MERE OM OS</h2>
        </div>

        <div class="row g-5 align-items-start">
          <div class="col-lg-7" data-reveal>
            <article class="press-editorial">
              <div class="press-byline">
                <span>Skrevet af <strong style="color:var(--ink);">André Bentsen</strong></span>
                <a href="mailto:andre@osterbroliv.dk" class="text-gold">andre@osterbroliv.dk</a>
              </div>

              <p>12 timer inden, der bliver sagt, vær så god, har kokken Sơn Phạm sat sin ingredienserne til sin Phở
                suppe til at simre i det nye køkken på Øster Farimagsgade.</p>

              <p>Her har Sàigòneer Bistro som et gastronomisk nytårsforsæt om at få københavnerne til at forelske sig i
                Vietnam slået dørene op til et hyggeligt sted, hvor små retter, der bedst kan sammenlignes med tapas,
                tager dig med på en smagsrejse, så snørklet, at den er taget direkte ud af en rejseguide for Ho Chi Min
                Stien.</p>

              <p>Men, hvor du måske kommer for de vietnamesiske specialiteter, er der en reel risiko for, at du kommer
                tilbage på grund af de friske cocktails, der er specialdesignet til at passe til de små
                tapasanretninger.</p>

              <blockquote class="press-pullquote">
                – Du kan måske godt se det lidt som en slags streetfood, bare serveret i hjemlige rammer. Det skal ikke
                være som en restaurant, men som en følelse af at være på besøg hjemme hos nogen i Vietnam, siger Sơn
                Phạm.
              </blockquote>

              <h3>Kontraster på en tallerken</h3>

              <p>Han har boet i København i snart fem år og forsøger at tage én særlig ting fra danskerne med ind i
                køkkenet.</p>

              <p>– Jeg har lært meget om hygge, griner han.</p>

              <p>I Sàigòneer Bistro forsøger han at samle kontrastfyldte retter på et bord fyldt med klassiske
                ingredienser og traditionelle smagsnuancer.</p>

              <p>– Men de fusioneres med moderne teknikker og sammensætninger og skulle gerne passe sammen med vores
                cocktails siger Sơn Phạm.</p>

              <p>Hvis vi oversætter hans begejstrede engelske korrekt, lover han, at holdet i restauranten kredser om
                detaljer, når de tilbereder retterne fra bunden´.</p>

              <blockquote class="press-pullquote">
                – Det betyder noget for mig og for smagen, at vi tillader mad at tage den tid det tager for at opnå den
                helt autentiske smag, siger han og tilføjer:
                <br>– Den skulle gerne smage hjemmelavet, men som en frisk oplevelse. Både i mad og cocktails.
              </blockquote>

              <p><strong style="color:var(--gold-bright);">Hvorfor er det vigtigt for dig med de her cocktails?</strong>
              </p>

              <p>– Det er mit engelske slet ikke godt nok til at forklare, men jeg elsker, at man kan smage, når det
                giver mening at mixe nuancerne i både smag og form. At tallerken og glas fuldender hinanden.</p>

              <p>På Øster Farimagsgade fortæller Sơn Phạm, at naboerne har været ekstremt venlige og taget godt imod
                personalet.</p>

              <p>– Når jeg spørger om hjælp, så tager de sig tid til at forklare mig tingene på engelsk. København er
                virkelig et smuk by, og man lærer meget af danskerne. Også madmæssigt. De laver noget af det bedste mad.
                Saigon betyder for mig livets krydderi, men er på en måde et helt madland i sig selv.</p>
            </article>
          </div>

          <div class="col-lg-5" data-reveal data-delay="140">
            <div class="press-media-card" data-lightbox="press-photos"
              data-caption="Køkkenchef Sơn Phạm i køkkenet hos Saigoner Bistro">
              <img src="{{ asset('assets/images/bistro/chef-kitchen.jpg') }}"
                alt="Kokken Sơn Phạm tilbereder friske råvarer i køkkenet">
            </div>

            <div class="press-media-card" data-lightbox="press-photos"
              data-caption="KøbenhavnLIV artikel om Saigoner Bistro">
              <img src="{{ asset('assets/images/bistro/press-article.jpg') }}"
                alt="Avisartikel fra KøbenhavnLIV: Ny restaurant lokker med vietnamesisk tapas, men vinder dig med cocktails">
            </div>
          </div>
        </div>
      </div>
    </section>
@endsection

