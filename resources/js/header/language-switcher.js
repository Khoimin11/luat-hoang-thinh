import { dismissOnOutsideClick } from './outside-dismiss';

export function initLanguageSwitcher(switcher) {
  const trigger = switcher.querySelector('.language-trigger');
  const mobile = window.matchMedia('(max-width: 767px)');
  const header = switcher.closest('.site-header');

  const close = () => {
    switcher.classList.remove('is-open');
    trigger.setAttribute('aria-expanded', 'false');
  };

  trigger.addEventListener('click', () => {
    const open = !switcher.classList.contains('is-open');
    if (open) header.dispatchEvent(new CustomEvent('header:panel-open', { detail: 'language' }));
    switcher.classList.toggle('is-open', open);
    trigger.setAttribute('aria-expanded', String(open));
  });
  header.addEventListener('header:panel-open', (event) => {
    if (event.detail !== 'language') close();
  });

  switcher.addEventListener('click', (event) => {
    const selected = event.target.closest('.language-option');
    if (!selected) return;

    close();
    if (selected.dataset.language !== switcher.dataset.language) {
      window.location.assign(selected.dataset.url);
    }
  });

  dismissOnOutsideClick({
    isOpen: () => mobile.matches && switcher.classList.contains('is-open'),
    contains: (target) => switcher.contains(target)
      || Boolean(target.closest('[data-menu-toggle], [data-search-toggle]')),
    close,
  });
  switcher.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
      close();
      trigger.focus({ preventScroll: true });
    }
  });
  switcher.addEventListener('focusout', (event) => {
    if (!switcher.contains(event.relatedTarget)) close();
  });
  mobile.addEventListener('change', close);
  document.addEventListener('turbo:before-visit', close);
  document.addEventListener('turbo:before-render', (event) => {
    const options = event.detail.newBody.querySelectorAll('.language-option');
    options.forEach((option) => {
      switcher.querySelector(`[data-language="${option.dataset.language}"]`).dataset.url = option.dataset.url;
    });
  });
}
