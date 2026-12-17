  <!-- Luxury Obsidian Footer -->
  <footer class="site-footer">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-4">
          <a href="{{ route('home') }}" aria-label="Saigoner Bistro">
            <img src="{{ asset('assets/images/brand/logo-light.png') }}" alt="Saigoner Bistro logo" class="footer-logo">
          </a>
          <p style="max-width:320px; font-size:0.94rem;">Autentiske vietnamesiske tapasretter, hovedretter og
            signaturcocktails ved kartoffelrækkerne i København Ø.</p>
          <div class="social-links" style="margin-top:20px;">
            <a href="https://www.instagram.com/@saigonerbistro" class="social-icon" target="_blank"
              rel="noopener noreferrer" aria-label="Instagram">
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <path
                  d="M12 2.2c3.2 0 3.6 0 4.9.1 1.2.1 1.8.2 2.2.4.6.2 1 .5 1.4.9.4.4.7.8.9 1.4.2.4.4 1.1.4 2.2.1 1.3.1 1.6.1 4.8s0 3.6-.1 4.9c-.1 1.2-.2 1.8-.4 2.2-.2.6-.5 1-.9 1.4-.4.4-.8.7-1.4.9-.4.2-1.1.4-2.2.4-1.3.1-1.6.1-4.9.1s-3.6 0-4.9-.1c-1.2-.1-1.8-.2-2.2-.4-.6-.2-1-.5-1.4-.9-.4-.4-.7-.8-.9-1.4-.2-.4-.4-1.1-.4-2.2-.1-1.3-.1-1.6-.1-4.9s0-3.6.1-4.9c.1-1.2.2-1.8.4-2.2.2-.6.5-1 .9-1.4.4-.4.8-.7 1.4-.9.4-.2 1.1-.4 2.2-.4 1.3-.1 1.6-.1 4.9-.1M12 0C8.7 0 8.3 0 7.1.1 5.8.1 4.9.3 4.1.6c-.8.3-1.5.7-2.2 1.4C1.2 2.7.8 3.4.5 4.2.2 5 .1 5.9 0 7.1 0 8.3 0 8.7 0 12s0 3.7.1 4.9c.1 1.2.2 2.1.5 2.9.3.8.7 1.5 1.4 2.2.7.7 1.4 1.1 2.2 1.4.8.3 1.7.5 2.9.5 1.2.1 1.6.1 4.9.1s3.7 0 4.9-.1c1.2-.1 2.1-.2 2.9-.5.8-.3 1.5-.7 2.2-1.4.7-.7 1.1-1.4 1.4-2.2.3-.8.5-1.7.5-2.9.1-1.2.1-1.6.1-4.9s0-3.7-.1-4.9c-.1-1.2-.2-2.1-.5-2.9-.3-.8-.7-1.5-1.4-2.2-.7-.7-1.4-1.1-2.2-1.4-.8-.3-1.7-.5-2.9-.5C15.7 0 15.3 0 12 0zm0 5.8a6.2 6.2 0 1 0 0 12.4 6.2 6.2 0 0 0 0-12.4zm0 10.2a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.4-11.8a1.44 1.44 0 1 0 0 2.88 1.44 1.44 0 0 0 0-2.88z" />
              </svg>
            </a>
            <a href="https://www.facebook.com/profile.php?id=61554125473344" class="social-icon" target="_blank"
              rel="noopener noreferrer" aria-label="Facebook">
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <path
                  d="M13.5 22v-8.8h3l.5-3.4h-3.5V7.6c0-1 .3-1.7 1.7-1.7H17V2.8c-.3 0-1.4-.1-2.7-.1-2.7 0-4.5 1.6-4.5 4.6v2.5H6.8v3.4h3V22h3.7z" />
              </svg>
            </a>
          </div>
        </div>

        <div class="col-6 col-lg-2">
          <h3 class="footer-heading">Navigation</h3>
          <ul class="footer-links">
            <li><a href="{{ route('home') }}">Forside</a></li>
            <li><a href="{{ route('menu') }}">Menu</a></li>
            <li><a href="{{ route('take-away') }}">Take Away</a></li>
            <li><a href="{{ route('kontakt') }}">Kontakt</a></li>
          </ul>
        </div>

        <div class="col-6 col-lg-3">
          <h3 class="footer-heading">Find os</h3>
          <ul class="footer-links">
            <li>Øster Farimagsgade 12</li>
            <li>2100 – København Ø</li>
            <li><a href="tel:+4541142100">+45 4114 2100</a></li>
            <li><a href="mailto:contact@saigonerbistro.dk">contact@saigonerbistro.dk</a></li>
          </ul>
        </div>

        <div class="col-lg-3">
          <h3 class="footer-heading">Åbningstider</h3>
          <ul class="footer-links">
            <li>Mandag: Lukket</li>
            <li>Tirs - Tors: 17:00 - 21:30</li>
            <li>Fre - Lør: 17:00 - 23:00</li>
            <li>Søndag: 12:00 - 15:30</li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <span>&copy; Saigoner Bistro</span>
      </div>
    </div>
  </footer>

