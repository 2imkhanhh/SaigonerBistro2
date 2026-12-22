@extends('layouts.public')

@section('title', $blocks->get('seo')?->title ?? 'Menu - Saigoner Bistro')
@section('meta_description', $blocks->get('seo')?->subtitle ?? 'Udforsk Saigoner Bistros menukort.')

@section('content')
    @php
        $hero = $blocks->get('hero');
        $cta = $blocks->get('cta_finale');
    @endphp

    <!-- Dark Culinary Hero -->
    <section class="hero hero--sub">
        <div class="hero__media">
            <img src="{{ $hero?->image_url ?? asset('assets/images/dishes/tapas-spread.jpg') }}"
                alt="Saigoner Bistro tapasbord og vin" class="hero__bg">
            <div class="hero__scrim"></div>
        </div>
        <div class="container hero__grid">
            <div class="hero__content">
                <h1 class="hero__title" style="margin-bottom:0;">{!! $hero?->title ?? 'Saigoner Bistro <span class="text-gold">Menu</span>' !!}</h1>
            </div>
        </div>
    </section>

    <!-- Sticky Frosted Category Bar -->
    <div class="menu-nav-bar">
        <div class="container">
            <div class="menu-tabs" role="tablist" aria-label="Menukategorier">
                <button type="button" class="menu-tab is-active" data-menu-tab="all" role="tab"
                    aria-selected="true">Alle
                    Menuer</button>
                @foreach ($categories as $cat)
                    <button type="button" class="menu-tab" data-menu-tab="{{ $cat->slug }}" role="tab"
                        aria-selected="false">{{ $cat->name }}</button>
                @endforeach
                <button type="button" class="menu-tab" data-menu-tab="printed" role="tab"
                    aria-selected="false">Menukort</button>
            </div>
        </div>
    </div>

    <!-- Fine Dining Menu Folio -->
    <section class="section section--glow" id="menu-folio">
        <div class="container">

            @foreach ($categories as $cat)
                @php $sections = $sectionsByTab->get($cat->slug, collect()); @endphp
                @if ($sections->isNotEmpty())
                    <div class="menu-panel" data-menu-panel="{{ $cat->slug }}">
                        <div class="row g-4 mb-5 align-items-stretch">
                            @foreach ($sections as $section)
                                @if ($section->side_image_path && $section->side_image_position === 'left')
                                    <div class="col-lg-4">
                                        <div class="folio-side-photo">
                                            <img src="{{ $section->side_image_url }}"
                                                alt="{{ $section->side_caption_title ?? $section->title }}" loading="lazy">
                                            <div class="folio-side-photo__caption">
                                                <h3 style="margin-bottom:6px;">{{ $section->side_caption_title }}</h3>
                                                <p style="font-size:0.9rem;">{{ $section->side_caption_text }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <div class="col-lg-{{ $section->column_span }}">
                                    <article class="folio-sheet">
                                        <div class="folio-header">
                                            <div>
                                                <h2 style="margin-bottom:0;">{{ $section->title }}</h2>
                                            </div>
                                            @if ($section->badge_price)
                                                <div class="folio-price">{{ $section->badge_price }}</div>
                                            @elseif($section->header_note)
                                                <span
                                                    style="font-size:0.88rem; color:var(--ink-muted); letter-spacing:0.08em; text-transform:uppercase;">{{ $section->header_note }}</span>
                                            @endif
                                        </div>

                                        @php
                                            $hasSplitColumns = $section->groups->contains(
                                                fn($g) => in_array($g->column_position, ['left', 'right']),
                                            );
                                        @endphp

                                        @if ($hasSplitColumns)
                                            <div class="row g-4">
                                                @foreach (['left', 'right'] as $colPos)
                                                    <div class="col-md-6">
                                                        @foreach ($section->groups->where('column_position', $colPos) as $group)
                                                            <div class="menu-group">
                                                                @if ($group->name)
                                                                    <h3
                                                                        class="menu-group__heading {{ $group->is_vietnamese_style ? 'menu-group__heading--vn' : '' }}">
                                                                        {{ $group->name }}</h3>
                                                                @endif
                                                                @foreach ($group->items as $item)
                                                                    <div class="dish-row">
                                                                        @if ($item->name && $item->price)
                                                                            <div class="dish-row__top">
                                                                                <span
                                                                                    class="dish-row__name">{{ $item->name }}</span>
                                                                                <span class="dish-row__dots"></span>
                                                                                <span
                                                                                    class="dish-row__price">{{ $item->price }}</span>
                                                                            </div>
                                                                        @elseif($item->name)
                                                                            <div class="dish-row__name">{{ $item->name }}
                                                                            </div>
                                                                        @endif
                                                                        @if ($item->description)
                                                                            <p class="dish-row__desc"
                                                                                @if ($item->is_italic_desc) style="font-style:italic; color:var(--ink-soft);" @endif>
                                                                                {{ $item->description }}</p>
                                                                        @endif
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            @foreach ($section->groups as $group)
                                                @if ($group->name)
                                                    <div class="menu-group">
                                                        <h3
                                                            class="menu-group__heading {{ $group->is_vietnamese_style ? 'menu-group__heading--vn' : '' }}">
                                                            {{ $group->name }}</h3>
                                                        @foreach ($group->items as $item)
                                                            <div class="dish-row">
                                                                @if ($item->name && $item->price)
                                                                    <div class="dish-row__top">
                                                                        <span
                                                                            class="dish-row__name">{{ $item->name }}</span>
                                                                        <span class="dish-row__dots"></span>
                                                                        <span
                                                                            class="dish-row__price">{{ $item->price }}</span>
                                                                    </div>
                                                                @elseif($item->name)
                                                                    <div class="dish-row__name">{{ $item->name }}</div>
                                                                @endif
                                                                @if ($item->description)
                                                                    <p class="dish-row__desc"
                                                                        @if ($item->is_italic_desc) style="font-style:italic; color:var(--ink-soft);" @endif>
                                                                        {{ $item->description }}</p>
                                                                @endif
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @else
                                                    @foreach ($group->items as $item)
                                                        <div class="dish-row">
                                                            @if ($item->name && $item->price)
                                                                <div class="dish-row__top">
                                                                    <span class="dish-row__name">{{ $item->name }}</span>
                                                                    <span class="dish-row__dots"></span>
                                                                    <span
                                                                        class="dish-row__price">{{ $item->price }}</span>
                                                                </div>
                                                            @elseif($item->name)
                                                                <div class="dish-row__name">{{ $item->name }}</div>
                                                            @endif
                                                            @if ($item->description)
                                                                <p class="dish-row__desc"
                                                                    @if ($item->is_italic_desc) style="font-style:italic; color:var(--ink-soft);" @endif>
                                                                    {{ $item->description }}</p>
                                                            @endif
                                                        </div>
                                                    @endforeach
                                                @endif
                                            @endforeach
                                        @endif

                                        @if (!empty($section->extra_data['wine_pairing']))
                                            <div class="folio-pairing">
                                                <div>
                                                    <span class="font-display text-gold"
                                                        style="font-size:1.5rem; letter-spacing:0.1em;">{{ $section->extra_data['wine_pairing']['title'] ?? 'WINE MENU PAIRING' }}</span>
                                                </div>
                                                <div
                                                    style="display:flex; gap:22px; font-family:var(--font-display); font-size:1.35rem; letter-spacing:0.06em;">
                                                    @foreach ($section->extra_data['wine_pairing']['options'] ?? [] as $opt)
                                                        <span>{{ $opt['label'] }}: <strong
                                                                class="text-gold">{{ $opt['price'] }}</strong></span>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif

                                        @if (!empty($section->extra_data['bottom_image']['path']))
                                            @php
                                                $bPath = $section->extra_data['bottom_image']['path'];
                                                $bUrl = str_starts_with($bPath, 'assets/')
                                                    ? asset($bPath)
                                                    : asset('storage/' . $bPath);
                                            @endphp
                                            <div style="margin-top:28px; overflow:hidden; border-radius:4px;">
                                                <img src="{{ $bUrl }}"
                                                    alt="{{ $section->extra_data['bottom_image']['alt'] ?? $section->title }}"
                                                    style="width:100%; aspect-ratio:4/3; object-fit:cover; object-position:center 72%;">
                                            </div>
                                        @endif
                                    </article>
                                </div>

                                @if ($section->side_image_path && $section->side_image_position !== 'left')
                                    <div class="col-lg-4">
                                        <div class="folio-side-photo">
                                            <img src="{{ $section->side_image_url }}"
                                                alt="{{ $section->side_caption_title ?? $section->title }}"
                                                loading="lazy">
                                            <div class="folio-side-photo__caption">
                                                <h3 style="margin-bottom:6px;">{{ $section->side_caption_title }}</h3>
                                                <p style="font-size:0.9rem;">{{ $section->side_caption_text }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach

            <!-- PRINTED MENU IMAGES -->
            @if ($printedMenuImages->isNotEmpty())
                <div class="menu-panel is-hidden" data-menu-panel="printed">
                    <div style="margin-bottom:28px;">
                        <h2 style="margin-bottom:4px;">Menukort</h2>
                    </div>

                    <div class="row g-4">
                        @foreach ($printedMenuImages as $menuImg)
                            <div class="col-md-6">
                                <div class="folio-sheet" style="padding:14px; cursor:pointer;"
                                    data-lightbox="printed-menu"
                                    data-caption="{{ $menuImg->caption ?? $menuImg->title }}">
                                    <img src="{{ $menuImg->image_url }}"
                                        alt="{{ $menuImg->alt_text ?? $menuImg->title }}"
                                        style="width:100%; height:auto; border-radius:4px; display:block;" loading="lazy">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </section>

    <!-- Dish & Atmosphere Bento Showcase -->
    <section class="section section--obsidian">
        <div class="container">
            <div class="section-header" data-reveal>
                <h2>{{ $hero?->subtitle ?? 'Fra vores bord til dit' }}</h2>
            </div>

            @if ($galleryItems->isNotEmpty())
                <div class="bento-carousel" data-bento-carousel data-reveal>
                    <button type="button" class="review-nav review-nav--prev bento-nav--prev" data-bento-prev
                        aria-label="Forrige billede">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M15 18l-6-6 6-6" />
                        </svg>
                    </button>

                    <div class="bento-stage" data-bento-stage>
                        <div class="bento-track" data-bento-track>
                            @foreach ($galleryItems as $item)
                                <div class="bento-card bento-card--slide" data-bento-slide
                                    data-lightbox="menu-photos" data-caption="{{ $item->caption ?? $item->title }}">
                                    <img src="{{ $item->image_url }}" alt="{{ $item->alt_text ?? $item->title }}">
                                    <div class="bento-card__meta">
                                        <div>
                                            <div class="bento-card__title">{{ $item->title }}</div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <button type="button" class="review-nav review-nav--next bento-nav--next" data-bento-next
                        aria-label="Næste billede">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M9 18l6-6-6-6" />
                        </svg>
                    </button>
                </div>
            @endif
        </div>
    </section>

    <!-- Bottom CTA -->
    <section class="cta-finale">
        <img src="{{ $cta?->image_url ?? asset('assets/images/bistro/dining-evening.jpg') }}"
            alt="Aftendækning hos Saigoner Bistro" class="cta-finale__bg">
        <div class="cta-finale__overlay"></div>
        <div class="container">
            <div class="cta-finale__inner" data-reveal>
                <h2 style="margin-bottom:2rem;">{{ $cta?->title ?? 'Book dit bord til aftenens smagsrejse' }}</h2>
                <div class="btn-row btn-row--center">
                    <a href="{{ $settings['booking_url'] ?? '#' }}" class="btn-lux btn-lux--crimson" target="_blank"
                        rel="noopener noreferrer">Book Bord</a>
                    <a href="{{ route('kontakt') }}" class="btn-lux btn-lux--gold">Find os &amp; Åbningstider</a>
                </div>
            </div>
        </div>
    </section>
@endsection
