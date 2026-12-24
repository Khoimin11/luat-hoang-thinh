<footer id="site-footer" class="site-footer" style="--footer-background: url('{{ asset('assets/images/Footer.png') }}')">
    {{-- Frame 1: thông tin công ty, các nhóm liên kết và thông tin liên hệ. --}}
    <div class="footer-main">
        <div class="footer-grid">
            <div class="footer-company">
                <a class="site-brand" href="{{ localized_route('home') }}" aria-label="{{ __('ui.brand_home') }}">
                    <img class="footer-logo" src="{{ asset('assets/images/logo-symbol.png') }}" alt="" width="64" height="64" loading="lazy">
                    <img class="footer-logo-wordmark" src="{{ asset('assets/images/logo-wordmark.png') }}" alt="Hoàng Thịnh Luật" width="320" height="48" loading="lazy">
                </a>
                <p class="footer-company-name">{{ __('ui.company_type') }}<strong>{{ __('ui.company_name') }}</strong></p>
                <p class="footer-tagline">{{ __('ui.tagline') }}</p>
                <div class="footer-socials" aria-label="{{ __('ui.social_media') }}">
                    <button type="button" disabled aria-label="Facebook"><img src="{{ asset('assets/icons/Frame-1.svg') }}" alt="" width="14" height="14"></button>
                    <button type="button" disabled aria-label="LinkedIn"><img src="{{ asset('assets/icons/linkedin.svg') }}" alt="" width="14" height="14"></button>
                    <button type="button" disabled aria-label="Instagram"><img src="{{ asset('assets/icons/Frame-2.svg') }}" alt="" width="14" height="14"></button>
                </div>
            </div>
            <nav class="footer-column footer-quick-links" aria-labelledby="quick-links-title">
                <h2 id="quick-links-title" class="footer-heading">{{ __('ui.quick_links') }}</h2>
                <ul class="footer-links">
                    <li><a href="{{ localized_route('home') }}">{{ __('ui.home') }}</a></li>
                    <li><a href="{{ localized_route('about') }}">{{ __('ui.about') }}</a></li>
                    <li><a href="{{ localized_route('practice-areas') }}">{{ __('ui.practice_areas') }}</a></li>
                    <li><a href="{{ localized_route('news') }}">{{ __('ui.news') }}</a></li>
                    <li><a href="{{ localized_route('contact') }}">{{ __('ui.contact') }}</a></li>
                </ul>
            </nav>
            <nav class="footer-column footer-legal-links" aria-labelledby="legal-links-title">
                <h2 id="legal-links-title" class="footer-heading">{{ __('ui.legal_links') }}</h2>
                <ul class="footer-links">
                    <li><a href="#" target="_blank" rel="noopener noreferrer">{{ __('ui.supreme_court') }}<span class="sr-only"> ({{ __('ui.new_tab') }})</span></a></li>
                    <li><a href="#" target="_blank" rel="noopener noreferrer">{{ __('ui.supreme_procuracy') }}<span class="sr-only"> ({{ __('ui.new_tab') }})</span></a></li>
                    <li><a href="#" target="_blank" rel="noopener noreferrer">{{ __('ui.ministry_of_justice') }}<span class="sr-only"> ({{ __('ui.new_tab') }})</span></a></li>
                    <li><a href="#" target="_blank" rel="noopener noreferrer">{{ __('ui.hcm_court') }}<span class="sr-only"> ({{ __('ui.new_tab') }})</span></a></li>
                    <li><a href="#" target="_blank" rel="noopener noreferrer">{{ __('ui.hcm_bar') }}<span class="sr-only"> ({{ __('ui.new_tab') }})</span></a></li>
                    <li><a href="#" target="_blank" rel="noopener noreferrer">{{ __('ui.government_portal') }}<span class="sr-only"> ({{ __('ui.new_tab') }})</span></a></li>
                    <li><a href="#" target="_blank" rel="noopener noreferrer">{{ __('ui.public_service_portal') }}<span class="sr-only"> ({{ __('ui.new_tab') }})</span></a></li>
                    <li><a href="#" target="_blank" rel="noopener noreferrer">{{ __('ui.business_registration') }}<span class="sr-only"> ({{ __('ui.new_tab') }})</span></a></li>
                </ul>
            </nav>
            <section id="footer-contact" class="footer-column" aria-labelledby="footer-contact-title">
                <h2 id="footer-contact-title" class="footer-heading">{{ __('ui.contact_info') }}</h2>
                <address class="footer-address">
                    <p><span>Email:</span> <a href="mailto:hoangthinhluat.lawfirm@gmail.com">hoangthinhluat.lawfirm@gmail.com</a></p>
                    <p><span>{{ __('ui.head_office') }}:</span> 40/9/8 Trần Văn Quang, P. Bảy Hiền, TP.HCM</p>
                    <p><span>{{ __('ui.office') }}:</span> 1124 Lạc Long Quân, P. Tân Hòa, TP.HCM</p>
                    <p><span>{{ __('ui.phone') }}:</span> <a href="tel:0913849072">0913.849.072</a></p>
                </address>
            </section>
            <div class="footer-map">
                <iframe
                    src="https://www.google.com/maps?q={{ rawurlencode('1124 Lạc Long Quân, TP.HCM, Việt Nam') }}&amp;hl={{ app()->getLocale() }}&amp;z=16&amp;output=embed"
                    title="{{ __('ui.office_map') }}"
                    width="420"
                    height="132"
                    loading="lazy"
                    referrerpolicy="strict-origin-when-cross-origin"
                    allowfullscreen
                ></iframe>
            </div>
        </div>
    </div>
    {{-- Frame 2: bản quyền. --}}
    <div class="footer-bottom"><p>Copyright {{ date('Y') }} © {{ __('ui.website_design') }}</p></div>
</footer>
