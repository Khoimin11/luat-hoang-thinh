<header id="site-header" class="site-header" data-turbo-permanent x-data="headerMenu">
    <div class="header-container">
        <a class="site-brand header-brand" href="{{ localized_route('home') }}" aria-label="{{ __('ui.brand_home') }}">
            <img class="header-logo-symbol" src="{{ asset('assets/images/logo-symbol.png') }}" width="64" height="64" alt="">
            <img class="header-logo-wordmark" src="{{ asset('assets/images/logo-wordmark.png') }}" width="260" height="38" alt="Hoàng Thịnh Luật — Law toward perfection">
        </a>
        <div class="header-right">
            <div class="header-navigation-viewport">
            <nav id="main-navigation" class="header-navigation" aria-label="{{ __('ui.main_navigation') }}" :class="{ 'is-open': menuOpen }" :inert="!isDesktop && !menuOpen">
                <a class="header-link {{ request()->routeIs('home', 'en.home') ? 'is-active' : '' }}" href="{{ localized_route('home') }}" @if(request()->routeIs('home', 'en.home')) aria-current="page" @endif>{{ __('ui.home') }}</a>
                <a class="header-link {{ request()->routeIs('about', 'en.about') ? 'is-active' : '' }}" href="{{ localized_route('about') }}" @if(request()->routeIs('about', 'en.about')) aria-current="page" @endif>{{ __('ui.about') }}</a>
                <div class="header-practice" data-practice-dropdown>
                    <a id="practice-menu-link" class="header-link {{ request()->routeIs('practice-areas', 'practice-areas.*', 'en.practice-areas', 'en.practice-areas.*') ? 'is-active' : '' }}" href="{{ localized_route('practice-areas') }}" @if(request()->routeIs('practice-areas', 'practice-areas.*', 'en.practice-areas', 'en.practice-areas.*')) aria-current="page" @endif>{{ __('ui.practice_areas') }}</a>
                    <button id="practice-menu-trigger" class="header-practice-toggle header-link-dropdown" type="button" aria-label="{{ __('ui.open_practice_areas') }}" aria-expanded="false" aria-controls="practice-menu" data-practice-trigger><img src="{{ asset('assets/icons/Icon.svg') }}" width="12" height="12" alt=""></button>
                    @include('partials.menu-dropdown')
                </div>
                <div class="header-knowledge" data-header-dropdown>
                    <a class="header-link {{ request()->routeIs('news', 'news.*', 'en.news', 'en.news.*') ? 'is-active' : '' }}" href="{{ localized_route('news') }}" @if(request()->routeIs('news', 'news.*', 'en.news', 'en.news.*')) aria-current="page" @endif>{{ __('ui.legal_knowledge') }}</a>
                    <button class="header-knowledge-toggle header-link-dropdown" type="button" aria-label="{{ __('ui.open_legal_knowledge') }}" aria-expanded="false" aria-controls="knowledge-menu" data-header-dropdown-trigger><img src="{{ asset('assets/icons/Icon.svg') }}" width="12" height="12" alt=""></button>
                    <div id="knowledge-menu" class="header-knowledge-panel" data-header-dropdown-panel hidden>
                        @foreach ($menuCategories as $newsCategory)
                            <a class="header-knowledge-item" href="{{ localized_route('news.category', ['slug' => $newsCategory->slug]) }}">{{ $newsCategory->name }}</a>
                        @endforeach
                    </div>
                </div>
                <a class="header-link {{ request()->routeIs('contact', 'en.contact') ? 'is-active' : '' }}" href="{{ localized_route('contact') }}" @if(request()->routeIs('contact', 'en.contact')) aria-current="page" @endif>{{ __('ui.contact') }}</a>
            </nav>
            </div>
            <div class="header-actions">
                <a class="header-hotline" href="" aria-label="{{ __('ui.free_consultation') }}: 0913 849 072">
                    <span class="hotline-copy"><small>{{ __('ui.free_consultation') }}</small><strong>0913.849.072</strong></span>
                    <span class="hotline-icon" aria-hidden="true">
                        <img src="{{ asset('assets/icons/phone-red.png') }}" width="48" height="48" alt="">
                    </span>
                </a>
                <button class="header-search" type="button" data-search-toggle aria-label="{{ __('ui.open_search') }}" data-open-label="{{ __('ui.open_search') }}" data-close-label="{{ __('ui.close_search') }}" aria-expanded="false" aria-controls="header-search-form">
                    <svg class="search-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m17 17 4 4"/></svg>
                </button>
                <div class="header-languages" data-language-switcher data-language="{{ app()->getLocale() }}" role="group" aria-label="{{ __('ui.choose_language') }}">
                    <button class="language-trigger" type="button" aria-expanded="false" aria-controls="language-options" aria-label="{{ __('ui.choose_language') }}">
                        <img class="language-flag" src="{{ asset(app()->isLocale('en') ? 'assets/icons/lang-eng.svg' : 'assets/icons/lang-vn.svg') }}" width="20" height="20" alt="">
                        <span>{{ app()->isLocale('en') ? 'EN' : 'VN' }}</span>
                    </button>
                    <div id="language-options" class="language-options">
                    @foreach ([['vi', 'VN', 'lang-vn.svg', 'Tiếng Việt'], ['en', 'EN', 'lang-eng.svg', 'English']] as [$code, $label, $flag, $name])
                        <button class="language-option" type="button" data-language="{{ $code }}" data-url="{{ $languageUrls[$code] }}" lang="{{ $code }}" aria-label="{{ $name }}" aria-pressed="{{ $code === app()->getLocale() ? 'true' : 'false' }}">
                            <img class="language-flag" src="{{ asset('assets/icons/'.$flag) }}" width="20" height="20" alt="">
                            <span>{{ $label }}</span>
                        </button>
                    @endforeach
                    </div>
                </div>
                <button class="menu-toggle" type="button" data-menu-toggle aria-controls="main-navigation" aria-expanded="false" :aria-expanded="menuOpen" aria-label="{{ __('ui.open_menu') }}" :aria-label="menuOpen ? $el.dataset.closeLabel : $el.dataset.openLabel" data-open-label="{{ __('ui.open_menu') }}" data-close-label="{{ __('ui.close_menu') }}" @click="setNavigation(!menuOpen)">
                    <svg class="menu-icon-open" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="3" y="5" width="18" height="2" rx="1"/><rect x="3" y="11" width="18" height="2" rx="1"/><rect x="3" y="17" width="18" height="2" rx="1"/></svg>
                </button>
            </div>
        </div>
    </div>
    <div class="header-menu-backdrop" aria-hidden="true" x-cloak x-show="menuOpen" x-transition.opacity.duration.250ms @click="setNavigation(false)"></div>
    <form id="header-search-form" class="header-search-form" action="{{ localized_route('search') }}" method="get" role="search" data-turbo="false" inert>
        <label class="sr-only" for="header-search-input">{{ __('ui.search') }}</label>
        <input id="header-search-input" type="search" name="q" placeholder="{{ __('ui.search') }}..." autocomplete="off">
        <input type="hidden" name="muc" value="{{ $searchScope }}" @disabled(!$searchScope)>
        <button class="header-search-submit" type="submit" aria-label="{{ __('ui.search') }}">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
        </button>
    </form>
</header>
