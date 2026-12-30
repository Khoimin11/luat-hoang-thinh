@extends('layouts.app')

@section('title', __('ui.contact'))

@section('content')
  {{-- Header và footer dùng chung từ layouts.app. --}}

  {{-- Section: Hero --}}
  <x-heroes.hero-page-1
    :title="__('ui.contact')"
    heading-id="contact-title"
    :image="asset('assets/images/hero-img-contact.png')"
    image-width="1920"
    image-height="650"
    :breadcrumbs="[
      ['label' => __('ui.home'), 'url' => localized_route('home')],
      ['label' => __('ui.contact')],
    ]"
  />

  {{-- Section: ContactInformation --}}
  <section class="contact-info-section" aria-labelledby="contact-company-title">
    <div class="contact-info-layout">
      <div class="contact-info-company">
        <img class="contact-info-logo" src="{{ asset('assets/images/logo-symbol.png') }}" alt="" width="120" height="120" loading="lazy">
        <h2 id="contact-company-title" class="contact-info-title">{{ __('ui.company_type') }}<br>{{ __('ui.company_name') }}</h2>

        <address class="contact-info-details">
          <div class="contact-info-addresses">
            <p><strong>{{ __('ui.head_office') }}:</strong><span>40/9/8 Trần Văn Quang, P. Bảy Hiền, TP.HCM</span></p>
            <p><strong>{{ __('ui.office') }}:</strong><span>1124 Lạc Long Quân, P. Tân Hòa, TP.HCM</span></p>
          </div>
          <div class="contact-info-channels">
            <p>Hotline/Zalo: <span class="contact-info-value">0913.849.072</span></p>
            <p>Email: <span class="contact-info-value">hoangthinhluat.lawfirm@gmail.com</span></p>
          </div>
        </address>

        <div class="contact-info-hours">
          <h3>{{ __('ui.working_hours') }}</h3>
          <p>{{ __('ui.working_days') }} <span>8:00 - 17:30</span></p>
          <p class="contact-info-hours-note">{{ __('ui.after_hours_note') }}</p>
        </div>

        {{-- Section: ContactSocials — bổ sung liên kết khi có URL chính thức. --}}
        <div class="contact-info-socials" role="group" aria-label="{{ __('ui.social_media') }}">
          @foreach ([['fb-icon.svg', 'Facebook'], ['linked-icon.svg', 'LinkedIn'], ['zalo-icon.svg', 'Zalo'], ['ytb-icon.svg', 'YouTube']] as [$icon, $label])
            <button type="button" disabled aria-label="{{ $label }}"><img src="{{ asset('assets/icons/'.$icon) }}" alt="" width="24" height="24" loading="lazy"></button>
          @endforeach
        </div>
      </div>

      {{-- Section: ContactMap --}}
      <div class="contact-info-map">
        <iframe
          src="https://www.google.com/maps?q={{ rawurlencode('1124 Lạc Long Quân, TP.HCM, Việt Nam') }}&amp;hl={{ app()->getLocale() }}&amp;z=16&amp;output=embed"
          title="{{ __('ui.office_map') }}"
          width="674"
          height="564"
          loading="lazy"
          referrerpolicy="strict-origin-when-cross-origin"
          allowfullscreen
        ></iframe>
      </div>
    </div>
  </section>

  {{-- Section: ContactForm --}}
  <section class="contact-message-section" aria-labelledby="contact-message-title">
    <div class="contact-message-intro">
      <div class="contact-message-copy">
        <h2 id="contact-message-title">{{ __('ui.contact_request') }}</h2>
        <p>{{ __('ui.contact_request_intro') }}</p>
      </div>
      <img class="contact-message-portrait" src="{{ asset('assets/images/contact-consultation-team.png') }}" alt="{{ __('ui.contact_team_alt') }}" width="1181" height="1332" loading="lazy">
    </div>

    <x-forms.consultation-form variant="light" />
  </section>
@endsection
