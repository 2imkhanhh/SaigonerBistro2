  <!-- Floating Obsidian Header -->
  <header class="site-header">
    <div class="container header-inner">
      <a href="{{ route('home') }}" class="brand-link" aria-label="Saigoner Bistro forside">
        <img src="{{ asset('assets/images/brand/logo-light.png') }}" alt="Saigoner Bistro logo" class="brand-logo">
      </a>

      <nav class="site-nav" aria-label="Hovednavigation">
        <ul class="nav-list">
          <li><a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}" @if(request()->routeIs('home')) aria-current="page" @endif>Forside</a></li>
          <li><a href="{{ route('menu') }}" class="nav-link {{ request()->routeIs('menu') ? 'is-active' : '' }}" @if(request()->routeIs('menu')) aria-current="page" @endif>Menu</a></li>
          <li><a href="{{ route('take-away') }}" class="nav-link {{ request()->routeIs('take-away') ? 'is-active' : '' }}" @if(request()->routeIs('take-away')) aria-current="page" @endif>Take Away</a></li>
          <li><a href="{{ route('kontakt') }}" class="nav-link {{ request()->routeIs('kontakt') ? 'is-active' : '' }}" @if(request()->routeIs('kontakt')) aria-current="page" @endif>Kontakt</a></li>
        </ul>
      </nav>

      <div class="header-actions">
        <a href="https://live.tebi.co/ecom/reservations/662376_9d857a9c17abefe701308232e953c8c048909cb44379c7cc7f8ed5cdf0fb355d"
          class="btn-lux btn-lux--crimson btn-lux--sm" target="_blank" rel="noopener noreferrer">Book bord</a>
        <button type="button" class="nav-toggle" data-nav-toggle aria-label="Åbn menu" aria-expanded="false">
          <span></span>
          <span></span>
          <span></span>
        </button>
      </div>
    </div>
  </header>

