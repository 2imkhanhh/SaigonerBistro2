  <!-- Mobile Fullscreen Drawer -->
  <div class="mobile-drawer" data-mobile-drawer aria-hidden="true">
    <ul class="mobile-nav-list">
      <li><a href="{{ route('home') }}" class="mobile-nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}"><span>Forside</span><span class="text-gold">01</span></a></li>
      <li><a href="{{ route('menu') }}" class="mobile-nav-link {{ request()->routeIs('menu') ? 'is-active' : '' }}"><span>Menu</span><span class="text-gold">02</span></a></li>
      <li><a href="{{ route('take-away') }}" class="mobile-nav-link {{ request()->routeIs('take-away') ? 'is-active' : '' }}"><span>Take Away</span><span class="text-gold">03</span></a></li>
      <li><a href="{{ route('kontakt') }}" class="mobile-nav-link {{ request()->routeIs('kontakt') ? 'is-active' : '' }}"><span>Kontakt</span><span class="text-gold">04</span></a></li>
    </ul>
    <div style="display:flex; flex-direction:column; gap:18px; padding-top:28px;">
      <a href="{{ $settings['booking_url'] ?? '#' }}"
        class="btn-lux btn-lux--crimson" target="_blank" rel="noopener noreferrer">Book bord</a>
      <div class="social-links">
        @if(!empty($settings['instagram_url']))
        <a href="{{ $settings['instagram_url'] }}" class="social-icon" target="_blank"
          rel="noopener noreferrer" aria-label="Instagram">
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <path
              d="M12 2.2c3.2 0 3.6 0 4.9.1 1.2.1 1.8.2 2.2.4.6.2 1 .5 1.4.9.4.4.7.8.9 1.4.2.4.4 1.1.4 2.2.1 1.3.1 1.6.1 4.8s0 3.6-.1 4.9c-.1 1.2-.2 1.8-.4 2.2-.2.6-.5 1-.9 1.4-.4.4-.8.7-1.4.9-.4.2-1.1.4-2.2.4-1.3.1-1.6.1-4.9.1s-3.6 0-4.9-.1c-1.2-.1-1.8-.2-2.2-.4-.6-.2-1-.5-1.4-.9-.4-.4-.7-.8-.9-1.4-.2-.4-.4-1.1-.4-2.2-.1-1.3-.1-1.6-.1-4.9s0-3.6.1-4.9c.1-1.2.2-1.8.4-2.2.2-.6.5-1 .9-1.4.4-.4.8-.7 1.4-.9.4-.2 1.1-.4 2.2-.4 1.3-.1 1.6-.1 4.9-.1M12 0C8.7 0 8.3 0 7.1.1 5.8.1 4.9.3 4.1.6c-.8.3-1.5.7-2.2 1.4C1.2 2.7.8 3.4.5 4.2.2 5 .1 5.9 0 7.1 0 8.3 0 8.7 0 12s0 3.7.1 4.9c.1 1.2.2 2.1.5 2.9.3.8.7 1.5 1.4 2.2.7.7 1.4 1.1 2.2 1.4.8.3 1.7.5 2.9.5 1.2.1 1.6.1 4.9.1s3.7 0 4.9-.1c1.2-.1 2.1-.2 2.9-.5.8-.3 1.5-.7 2.2-1.4.7-.7 1.1-1.4 1.4-2.2.3-.8.5-1.7.5-2.9.1-1.2.1-1.6.1-4.9s0-3.7-.1-4.9c-.1-1.2-.2-2.1-.5-2.9-.3-.8-.7-1.5-1.4-2.2-.7-.7-1.4-1.1-2.2-1.4-.8-.3-1.7-.5-2.9-.5C15.7 0 15.3 0 12 0zm0 5.8a6.2 6.2 0 1 0 0 12.4 6.2 6.2 0 0 0 0-12.4zm0 10.2a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.4-11.8a1.44 1.44 0 1 0 0 2.88 1.44 1.44 0 0 0 0-2.88z" />
          </svg>
        </a>
        @endif
        @if(!empty($settings['facebook_url']))
        <a href="{{ $settings['facebook_url'] }}" class="social-icon" target="_blank"
          rel="noopener noreferrer" aria-label="Facebook">
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <path
              d="M13.5 22v-8.8h3l.5-3.4h-3.5V7.6c0-1 .3-1.7 1.7-1.7H17V2.8c-.3 0-1.4-.1-2.7-.1-2.7 0-4.5 1.6-4.5 4.6v2.5H6.8v3.4h3V22h3.7z" />
          </svg>
        </a>
        @endif
      </div>
    </div>
  </div>
