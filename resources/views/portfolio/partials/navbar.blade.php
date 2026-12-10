@php
    $navItems = [
        ['id' => 'intro',   'label' => 'Intro'],
        ['id' => 'about',   'label' => 'About'],
        ['id' => 'toolkit', 'label' => 'Toolkit'],
        ['id' => 'works',   'label' => 'Works'],
        ['id' => 'journey', 'label' => 'Journey'],
        ['id' => 'beyond',  'label' => 'Beyond'],
        ['id' => 'connect', 'label' => 'Connect'],
    ];
    $brandClean = rtrim($profile->brand_name ?? 'florence', '.');
@endphp

<header class="fl-header" id="flHeader">
    <div class="fl-container fl-nav-inner">
        <a href="#intro" class="fl-brand" aria-label="{{ $brandClean }} home">
            {{ strtolower($brandClean) }}<span class="fl-brand__dot">.</span>
        </a>

        <nav class="fl-nav" aria-label="Primary Navigation">
            <ul class="fl-nav__list">
                @foreach($navItems as $index => $item)
                    <li>
                        <a
                            href="#{{ $item['id'] }}"
                            class="fl-nav__link {{ $index === 0 ? 'is-active' : '' }}"
                            data-nav-link="{{ $item['id'] }}"
                        >
                            {{ $item['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <button
            type="button"
            class="fl-menu-btn"
            id="flMenuToggle"
            aria-label="Toggle navigation menu"
            aria-expanded="false"
            aria-controls="flMobileDrawer"
        >
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</header>

<aside class="fl-mobile-drawer" id="flMobileDrawer" aria-hidden="true">
    <div class="fl-mobile-drawer__head">
        <span class="fl-brand">{{ strtolower($brandClean) }}<span class="fl-brand__dot">.</span></span>
        <button type="button" class="fl-mobile-drawer__close" id="flMenuClose" aria-label="Close menu">&times;</button>
    </div>
    <ul class="fl-mobile-drawer__list">
        @foreach($navItems as $index => $item)
            <li>
                <a href="#{{ $item['id'] }}" class="fl-mobile-drawer__link" data-mobile-link>
                    <span class="fl-mobile-drawer__num">0{{ $index + 1 }}</span>
                    <span>{{ $item['label'] }}</span>
                </a>
            </li>
        @endforeach
    </ul>
</aside>
<div class="fl-drawer-backdrop" id="flDrawerBackdrop" aria-hidden="true"></div>
