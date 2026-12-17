@extends('layouts.public')

@section('title', 'Saigoner Bistro - Vietnamesisk Fine Dining & Tapas i København Ø')
@section('meta_description', 'Oplev Saigons farverige smage i hjertet af København. Vietnamesiske tapasretter, autentiske hovedretter og signaturcocktails på Øster Farimagsgade 12.')

@section('content')
    <!-- Cinematic Asymmetric Hero -->
    <section class="hero">
      <div class="hero__media">
        <img src="{{ asset('assets/images/bistro/dining-evening.jpg') }}" alt="Stemningsfuldt aftendækket bord hos Saigoner Bistro"
          class="hero__bg">
        <div class="hero__scrim"></div>
      </div>

      <div class="container hero__grid">
        <div class="row g-5 align-items-end">
          <div class="col-lg-7">
            <h1 class="hero__title">Oplev <span class="text-gold">Saigons</span> farverige smage i hjertet af København
            </h1>
            <p class="hero__subtitle">Besøg Københavns nye vietnamesiske restaurant og gå på opdagelse i vores udvalg af
              tapasretter, der er nøje udvalgt og tilberedt efter traditionelle opskrifter der emmer af autentiske
              smage, som var du i på besøg i Saigons gastromiske hjemmekøkkener.</p>
            <div class="btn-row">
              <a href="https://live.tebi.co/ecom/reservations/662376_9d857a9c17abefe701308232e953c8c048909cb44379c7cc7f8ed5cdf0fb355d"
                class="btn-lux btn-lux--crimson" target="_blank" rel="noopener noreferrer">Book bord</a>
              <a href="{{ route('menu') }}" class="btn-lux btn-lux--gold">Se menukort</a>
            </div>
          </div>

          <div class="col-lg-5">
            <aside class="hero-spotlight" aria-label="Aftenens menuer">
              <div class="hero-spotlight__img-wrap">
                <img src="{{ asset('assets/images/dishes/grilled-scallop.jpg') }}"
                  alt="Grillet kammusling med forårsløg og chilisalsa">
              </div>
              <div class="hero-spotlight__row">
                <span class="hero-spotlight__name">Tasting Menu</span>
                <span class="hero-spotlight__price">495,-</span>
              </div>
              <div class="hero-spotlight__row">
                <span class="hero-spotlight__name">Tapas Menu</span>
                <span class="hero-spotlight__price">275,-</span>
              </div>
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
              <img src="{{ asset('assets/images/bistro/dining-daylight.jpg') }}"
                alt="Lyst spiselokale med mørke borde hos Saigoner Bistro" class="editorial-stack__main">
            </div>
          </div>

          <div class="col-lg-7" data-reveal data-delay="120">
            <div class="story-copy">
              <h2 style="margin-bottom:1.1rem;">Vores passion, familie og hjem - En rejse til Saigon og tilbage igen
              </h2>
              <p class="story-dropcap">Mit navn er Bao og efter 6 år som kok i Danmark har jeg kastet mig ud i dette nye
                eventyr, som jeg glæder mig til at dele med dig. Jeg er opvokset i Saigon og har gennem mange år
                udviklet min passion for traditionelle vietnamesiske smagsoplevelser, som jeg ønsker at kombinere og
                nytænke i et nordisk kontekst. Jeg begejstret for at tage dig med på denne rejse og byde dig velkommen i
                vores nye restaurant, som jeg ikke kun betragter som et spisested - men som mit eget hjem, hvor vores
                lille “familie” - som er teamet og sjælen bag Saigoner Bistro - vil tage i mod dig med hjertevarme og
                smil.</p>

              <p>Jeg håber, at du vil nyde denne kulinariske rejse, hvor hvert måltid fortæller en historie om kærlighed
                til det autentiske vietnamesiske køkken. Trods den rolige og minimalistiske tilgang i min madlavning
                sigter jeg mod at skabe en oplevelse, der føles mere som en eksplosion af smagsnuancer, som du ikke
                møder i hverdagen.</p>

              <p>Jeg byder dig af hjertet indenfor og tage med på denne rejse med mig og hele vores team. Vi vil
                bestræbe os på at få dig til at føle dig hjemme, afslappet og ekstrem veltilpas. Vi sætter pris på ros
                og ris og din tilfredshed betyder mere end bare endnu en kunde - men snarere en integreret del af vores
                udvidede familie.</p>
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
            <img src="{{ asset('assets/images/bistro/chef-bar.jpg') }}"
              alt="Køkkenchef Son Pham bag cocktailbaren hos Saigoner Bistro">
          </div>
        </div>
        <div class="col-lg-6" data-reveal data-delay="120">
          <div class="chef-stage__content">
            <div class="chef-quote-mark" aria-hidden="true">“</div>
            <blockquote class="chef-quote">
              Det betyder noget for mig og for smagen, at vi tillader mad at tage den tid det tager for at opnå den helt
              autentiske smag,
            </blockquote>
            <div class="chef-author">Køkkenchef, Son Pham</div>
          </div>
        </div>
      </div>
    </section>

    <!-- Interactive Editorial Ledger ("En Saigoner helt ind til hjertet!") -->
    <section class="section section--glow" id="saigoner-aand">
      <div class="container" style="position:relative; z-index:1;">
        <div class="section-header" data-reveal>
          <h2 style="margin-bottom:1rem;">En Saigoner helt ind til hjertet!</h2>
        </div>

        <div class="spirit-ledger" data-reveal>
          <article class="spirit-row">
            <div class="spirit-row__num">01</div>
            <h3 class="spirit-row__title">Entusiastiske og glade</h3>
            <p class="spirit-row__desc">Saigon-folk er kendt for deres entusiasme og glæde. De er altid klar til at
              hjælpe og byde gæster velkommen i deres liv. Dette afspejles i deres smil og venlighed.</p>
          </article>

          <article class="spirit-row">
            <div class="spirit-row__num">02</div>
            <h3 class="spirit-row__title">Kreativt sind</h3>
            <p class="spirit-row__desc">Med en blanding af tradition og innovation har folk fra Saigon ofte en kreativ
              tilgang til mange områder, fra gadekunst til madlavning og mode. De stræber altid efter at fremme
              udvikling og innovation.</p>
          </article>

          <article class="spirit-row">
            <div class="spirit-row__num">03</div>
            <h3 class="spirit-row__title">Madelskere</h3>
            <p class="spirit-row__desc">Saigon-folk elsker mad og er ivrige efter at prøve nye retter. Byen er kendt for
              sin lækre og varierede gadekøkken.</p>
          </article>

          <article class="spirit-row">
            <div class="spirit-row__num">04</div>
            <h3 class="spirit-row__title">Sociale og gode kommunikatorer</h3>
            <p class="spirit-row__desc">Folk fra Saigon er kendt for deres sociale natur og evne til at kommunikere godt
              med andre. De er nemme at blive venner med og møde nye mennesker.</p>
          </article>

          <article class="spirit-row">
            <div class="spirit-row__num">05</div>
            <h3 class="spirit-row__title">Tålmodighed og udholdenhed</h3>
            <p class="spirit-row__desc">Livet i Saigon kan være ustabilt og udfordrende, men indbyggerne viser ofte
              tålmodighed og udholdenhed i mødet med vanskeligheder.</p>
          </article>

          <article class="spirit-row">
            <div class="spirit-row__num">06</div>
            <h3 class="spirit-row__title">Passion og dedikation</h3>
            <p class="spirit-row__desc">Saigon-folk lever med passion og dedikation, uanset om det handler om arbejde,
              samfund eller bevarelse af lokal kultur.</p>
          </article>
        </div>
      </div>
    </section>

    <!-- Asymmetric Fine-Dining Bento Gallery -->
    <section class="section section--obsidian">
      <div class="container">
        <div class="row g-4 align-items-end mb-5" data-reveal>
          <div class="col-lg-7">
            <h2>Kontraster på tallerken og i glas</h2>
          </div>
          <div class="col-lg-5" style="text-align:right;">
            <a href="{{ route('menu') }}" class="btn-lux btn-lux--gold btn-lux--sm">Udforsk hele menukortet &rarr;</a>
          </div>
        </div>

        <div class="bento-gallery" data-reveal>
          <div class="bento-card bento-card--feature" data-lightbox="home-gallery"
            data-caption="Tapas Collection — Udvalg af små retter, forårsruller, wontons og kammusling">
            <img src="{{ asset('assets/images/dishes/tapas-spread.jpg') }}" alt="Tapasbord med vietnamesiske retter og vin"
              loading="lazy">
            <div class="bento-card__meta">
              <div class="bento-card__title">Tapas Collection</div>
            </div>
          </div>

          <div class="bento-card bento-card--portrait" data-lightbox="home-gallery"
            data-caption="Phở bò — 12 timers simret oksebouillon med friske krydderurter">
            <img src="{{ asset('assets/images/dishes/pho-bo.jpg') }}" alt="Phở bò med friske urter og chili" loading="lazy">
            <div class="bento-card__meta">
              <div class="bento-card__title">Phở bò</div>
            </div>
          </div>

          <div class="bento-card bento-card--portrait" data-lightbox="home-gallery"
            data-caption="The Kim Chili & Signatur Cocktails — Specialdesignet til vores tapas">
            <img src="{{ asset('assets/images/dishes/chili-cocktail.jpg') }}" alt="Signaturcocktail med chili, agurk og lime"
              loading="lazy">
            <div class="bento-card__meta">
              <div class="bento-card__title">Signatur Cocktails</div>
            </div>
          </div>

          <div class="bento-card bento-card--portrait" data-lightbox="home-gallery"
            data-caption="Gỏi cuốn — Friske sommerruller med hoisin- og peanutsauce">
            <img src="{{ asset('assets/images/dishes/summer-rolls.jpg') }}" alt="Friske vietnamesiske sommerruller med sesam"
              loading="lazy">
            <div class="bento-card__meta">
              <div class="bento-card__title">Gỏi cuốn</div>
            </div>
          </div>

          <div class="bento-card bento-card--portrait" data-lightbox="home-gallery"
            data-caption="Cơm sườn — Marineret svinekød med citrongræs, hvidløg og sesam">
            <img src="{{ asset('assets/images/dishes/grilled-pork.jpg') }}" alt="Grillet marineret svinekød med sesam" loading="lazy">
            <div class="bento-card__meta">
              <div class="bento-card__title">Cơm sườn</div>
            </div>
          </div>

          <div class="bento-card bento-card--portrait" data-lightbox="home-gallery"
            data-caption="Hoành thánh tôm thịt — Sprøde wontons med rejer og svinekød">
            <img src="{{ asset('assets/images/dishes/crispy-wontons.jpg') }}" alt="Sprøde wontons med dip" loading="lazy">
            <div class="bento-card__meta">
              <div class="bento-card__title">Hoành thánh</div>
            </div>
          </div>

          <div class="bento-card bento-card--portrait" data-lightbox="home-gallery"
            data-caption="Sweet Moments — Vietnamesisk dessert med mango og frisk mynte">
            <img src="{{ asset('assets/images/dishes/mango-dessert.jpg') }}" alt="Vietnamesisk dessert med mango og mynte"
              loading="lazy">
            <div class="bento-card__meta">
              <div class="bento-card__title">Sweet Moments</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Guest Reviews Carousel (3-Card Center Mode) -->
    <section class="section">
      <div class="container">
        <div class="section-header" data-reveal>
          <h2>Hvad vores gæster siger</h2>
        </div>

        <div class="review-carousel" data-review-carousel data-reveal>
          <button type="button" class="review-nav review-nav--prev" data-review-prev aria-label="Forrige anmeldelse">
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <path d="M15 18l-6-6 6-6" />
            </svg>
          </button>

          <div class="review-stage" data-review-stage>
            <div class="review-track" data-review-track>
              <!-- Slide 0 (Default Center Active — Original Dinnerbooking Review) -->
              <article class="review-card is-active" data-review-slide="0">
                <div class="review-stars" aria-label="5 ud af 5 stjerner">
                  <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.86L12 17.77 5.82 21 7 14.14 2 9.27l7.1-1.01L12 2z" />
                  </svg>
                  <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.86L12 17.77 5.82 21 7 14.14 2 9.27l7.1-1.01L12 2z" />
                  </svg>
                  <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.86L12 17.77 5.82 21 7 14.14 2 9.27l7.1-1.01L12 2z" />
                  </svg>
                  <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.86L12 17.77 5.82 21 7 14.14 2 9.27l7.1-1.01L12 2z" />
                  </svg>
                  <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.86L12 17.77 5.82 21 7 14.14 2 9.27l7.1-1.01L12 2z" />
                  </svg>
                </div>
                <p class="review-card__text">“Dejligt besøg med især rigtig god og levende betjening. Lækre forretter og
                  god hovedret. Alt i alt en fin oplevelse og helt sikkert anbefalelsesværdig”</p>
                <div class="review-person">
                  <div class="review-avatar" aria-hidden="true">M</div>
                  <div>
                    <div class="review-person__name">Martin</div>
                    <div class="review-person__date">Dinnerbooking</div>
                  </div>
                </div>
              </article>

              <!-- Slide 1 (Original KøbenhavnLIV / ØsterbroLIV Press Quote) -->
              <article class="review-card is-next" data-review-slide="1">
                <div class="review-stars" aria-label="5 ud af 5 stjerner">
                  <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.86L12 17.77 5.82 21 7 14.14 2 9.27l7.1-1.01L12 2z" />
                  </svg>
                  <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.86L12 17.77 5.82 21 7 14.14 2 9.27l7.1-1.01L12 2z" />
                  </svg>
                  <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.86L12 17.77 5.82 21 7 14.14 2 9.27l7.1-1.01L12 2z" />
                  </svg>
                  <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.86L12 17.77 5.82 21 7 14.14 2 9.27l7.1-1.01L12 2z" />
                  </svg>
                  <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.86L12 17.77 5.82 21 7 14.14 2 9.27l7.1-1.01L12 2z" />
                  </svg>
                </div>
                <p class="review-card__text">“Du kan godt gøre dig klar til at blive forført af Vietnam, én lille bid ad
                  gangen. Suppen alene har simret i 12 timer, inden du får den serveret med et smil, men det er
                  Sàigòners cocktails, der sender dig ned af Ho Chi Min stien.”</p>
                <div class="review-person">
                  <div class="review-avatar" aria-hidden="true">AB</div>
                  <div>
                    <div class="review-person__name">André Bentsen</div>
                    <div class="review-person__date">ØsterbroLIV &middot; KøbenhavnLIV</div>
                  </div>
                </div>
              </article>

              <!-- Slide 2 -->
              <article class="review-card" data-review-slide="2">
                <div class="review-stars" aria-label="5 ud af 5 stjerner">
                  <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.86L12 17.77 5.82 21 7 14.14 2 9.27l7.1-1.01L12 2z" />
                  </svg>
                  <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.86L12 17.77 5.82 21 7 14.14 2 9.27l7.1-1.01L12 2z" />
                  </svg>
                  <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.86L12 17.77 5.82 21 7 14.14 2 9.27l7.1-1.01L12 2z" />
                  </svg>
                  <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.86L12 17.77 5.82 21 7 14.14 2 9.27l7.1-1.01L12 2z" />
                  </svg>
                  <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.86L12 17.77 5.82 21 7 14.14 2 9.27l7.1-1.01L12 2z" />
                  </svg>
                </div>
                <p class="review-card__text">“Fantastisk stemning ved kartoffelrækkerne! Vi delte Tasting Menu med
                  grillet kammusling, sprøde forårsruller og cremet kokoskarry – og signaturcocktailsene sad lige i
                  skabet. Vi kommer helt sikkert igen.”</p>
                <div class="review-person">
                  <div class="review-avatar" aria-hidden="true">S</div>
                  <div>
                    <div class="review-person__name">Sofie &amp; Kasper</div>
                    <div class="review-person__date">Dinnerbooking</div>
                  </div>
                </div>
              </article>

              <!-- Slide 3 -->
              <article class="review-card is-prev" data-review-slide="3">
                <div class="review-stars" aria-label="5 ud af 5 stjerner">
                  <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.86L12 17.77 5.82 21 7 14.14 2 9.27l7.1-1.01L12 2z" />
                  </svg>
                  <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.86L12 17.77 5.82 21 7 14.14 2 9.27l7.1-1.01L12 2z" />
                  </svg>
                  <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.86L12 17.77 5.82 21 7 14.14 2 9.27l7.1-1.01L12 2z" />
                  </svg>
                  <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.86L12 17.77 5.82 21 7 14.14 2 9.27l7.1-1.01L12 2z" />
                  </svg>
                  <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.86L12 17.77 5.82 21 7 14.14 2 9.27l7.1-1.01L12 2z" />
                  </svg>
                </div>
                <p class="review-card__text">“Autentisk vietnamesisk smag i rolige, hyggelige rammer. Deres Phở bò har
                  en utrolig dybde i bouillonen, og personalet får én til at føle sig helt hjemme fra første øjeblik.”
                </p>
                <div class="review-person">
                  <div class="review-avatar" aria-hidden="true">H</div>
                  <div>
                    <div class="review-person__name">Henrik</div>
                    <div class="review-person__date">Google Anmeldelse</div>
                  </div>
                </div>
              </article>
            </div>
          </div>

          <button type="button" class="review-nav review-nav--next" data-review-next aria-label="Næste anmeldelse">
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <path d="M9 18l6-6-6-6" />
            </svg>
          </button>

          <div class="review-dots" data-review-dots role="tablist" aria-label="Vælg anmeldelse">
            <button type="button" class="review-dot is-active" data-review-dot="0" aria-label="Anmeldelse 1"></button>
            <button type="button" class="review-dot" data-review-dot="1" aria-label="Anmeldelse 2"></button>
            <button type="button" class="review-dot" data-review-dot="2" aria-label="Anmeldelse 3"></button>
            <button type="button" class="review-dot" data-review-dot="3" aria-label="Anmeldelse 4"></button>
          </div>
        </div>
      </div>
    </section>

    <!-- Cinematic Reservation Finale -->
    <section class="cta-finale">
      <img src="{{ asset('assets/images/dishes/tapas-spread.jpg') }}"
        alt="Udvalg af vietnamesiske tapasretter og vin hos Saigoner Bistro" class="cta-finale__bg">
      <div class="cta-finale__overlay"></div>
      <div class="container">
        <div class="cta-finale__inner" data-reveal>
          <h2 style="margin-bottom:2rem;">Reserver et bord til en uformel og hjertevarm aften med vores lækre tapas
            anretninger og velsmagende hovedretter.</h2>
          <div class="btn-row btn-row--center">
            <a href="{{ route('menu') }}" class="btn-lux btn-lux--gold">Se menukort</a>
            <a href="https://live.tebi.co/ecom/reservations/662376_9d857a9c17abefe701308232e953c8c048909cb44379c7cc7f8ed5cdf0fb355d"
              class="btn-lux btn-lux--crimson" target="_blank" rel="noopener noreferrer">Book bord</a>
          </div>
        </div>
      </div>
    </section>
@endsection

