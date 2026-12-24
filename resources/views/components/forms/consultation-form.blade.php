@props(['variant' => 'dark'])

{{-- Section: ConsultationForm — cùng trường dữ liệu và validation cho hai giao diện. --}}
<form {{ $attributes->class(['about-consultation-form', 'consultation-form--light' => $variant === 'light']) }} action="{{ route('consultations.store') }}" method="post" novalidate aria-label="{{ __('ui.consultation_form') }}" data-consultation-form data-turbo="false">
  <h3 class="sr-only">{{ __('ui.consultation_intro') }}</h3>
  <div class="about-form-row">
    <div>
      <label for="consultation-name">{{ __('ui.full_name') }}</label>
      <input id="consultation-name" name="name" autocomplete="name" required minlength="2" maxlength="100" aria-describedby="consultation-name-error" placeholder="{{ __('ui.full_name') }}">
      <p id="consultation-name-error" class="about-form-error" aria-live="polite" hidden></p>
    </div>
    <div>
      <label for="consultation-phone">{{ __('ui.phone_number') }}</label>
      <input id="consultation-phone" name="phone" type="tel" autocomplete="tel" required maxlength="16" aria-describedby="consultation-phone-error" placeholder="{{ __('ui.phone_number') }}">
      <p id="consultation-phone-error" class="about-form-error" aria-live="polite" hidden></p>
    </div>
  </div>
  <div class="about-form-row">
    <div>
      <label for="consultation-email">Email</label>
      <input id="consultation-email" name="email" type="email" autocomplete="email" required maxlength="255" aria-describedby="consultation-email-error" placeholder="Email">
      <p id="consultation-email-error" class="about-form-error" aria-live="polite" hidden></p>
    </div>
    <div>
      <label for="consultation-service">{{ __('ui.consultation_service') }}</label>
      <input id="consultation-service" name="service" required maxlength="150" aria-describedby="consultation-service-error" placeholder="{{ __('ui.consultation_service') }}">
      <p id="consultation-service-error" class="about-form-error" aria-live="polite" hidden></p>
    </div>
  </div>
  <div>
    <label for="consultation-message">{{ __('ui.consultation_details') }}</label>
    <textarea id="consultation-message" name="message" rows="6" required minlength="10" maxlength="2000" aria-describedby="consultation-message-error" placeholder="{{ __('ui.consultation_placeholder') }}"></textarea>
    <p id="consultation-message-error" class="about-form-error" aria-live="polite" hidden></p>
  </div>
  <button type="submit"><span data-submit-label>{{ __('ui.send_message') }}</span> <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M3 12h18m-6-6 6 6-6 6"/></svg></button>
</form>
