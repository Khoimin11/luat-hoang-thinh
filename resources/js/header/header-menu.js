import { dismissOnOutsideClick } from './outside-dismiss';

export function headerMenu() {
  return {
    menuOpen: false,
    isDesktop: window.matchMedia('(min-width: 1536px)').matches,
    init() {
      this.cleanup = initHeaderMenu(this.$el, this);
    },
    destroy() {
      this.cleanup();
    },
  };
}

function initHeaderMenu(header, menu) {
  const controller = new AbortController();
  const { signal } = controller;
  const navigation = header.querySelector('.header-navigation');
  const menuToggle = header.querySelector('[data-menu-toggle]');
  const dropdowns = [...header.querySelectorAll('[data-practice-dropdown], [data-header-dropdown]')].map((element) => ({
    element,
    trigger: element.querySelector('[data-practice-trigger], [data-header-dropdown-trigger]'),
    panel: element.querySelector('[data-practice-panel], [data-header-dropdown-panel]'),
    closeTimer: null,
    openedByHover: false,
  }));
  const desktop = window.matchMedia('(min-width: 1536px)');
  const hover = window.matchMedia('(hover: hover)');
  const mobile = window.matchMedia('(max-width: 767px)');
  let lastScrollY = window.scrollY;
  let scrollFrame = 0;
  let scrollOffset = 0;

  const showHeader = () => {
    scrollOffset = 0;
    header.style.setProperty('--header-scroll-offset', '0px');
    lastScrollY = window.scrollY;
  };
  const updateHeaderVisibility = () => {
    scrollFrame = 0;
    const position = Math.max(0, window.scrollY);
    if (!mobile.matches || menu.menuOpen || header.querySelector('.header-search-form.is-open') || header.querySelector(':focus-visible')
      || position <= 0) {
      showHeader();
      return;
    }
    const delta = position - lastScrollY;
    scrollOffset = Math.min(header.offsetHeight, Math.max(0, scrollOffset + delta));
    header.style.setProperty('--header-scroll-offset', `${scrollOffset}px`);
    lastScrollY = position;
  };
  window.addEventListener('scroll', () => {
    if (!scrollFrame) scrollFrame = requestAnimationFrame(updateHeaderVisibility);
  }, { passive: true, signal });
  mobile.addEventListener('change', showHeader, { signal });
  header.addEventListener('focusin', showHeader, { signal });
  header.addEventListener('header:search-close', showHeader, { signal });
  document.addEventListener('turbo:load', showHeader, { signal });

  // Panel cuộn trong phần màn hình còn lại bên dưới hàng logo.
  const updateHeaderHeight = () => {
    const height = Math.ceil(header.getBoundingClientRect().height);
    const viewportHeight = window.visualViewport?.height ?? window.innerHeight;
    header.style.setProperty('--header-height', `${height}px`);
    header.style.setProperty('--menu-max-height', `${Math.max(0, Math.floor(viewportHeight - height))}px`);
  };
  const headerObserver = new ResizeObserver(updateHeaderHeight);
  headerObserver.observe(header);
  window.addEventListener('resize', updateHeaderHeight, { signal });
  window.visualViewport?.addEventListener('resize', updateHeaderHeight, { signal });
  updateHeaderHeight();

  const setDropdown = (dropdown, open, fromHover = false) => {
    if (open && desktop.matches) {
      header.dispatchEvent(new CustomEvent('header:panel-open', { detail: 'menu' }));
    }
    clearTimeout(dropdown.closeTimer);
    dropdown.closeTimer = null;
    dropdown.openedByHover = open && fromHover;
    dropdown.trigger.setAttribute('aria-expanded', String(open));
    dropdown.panel.hidden = !open;
    if (open) dropdowns.filter((other) => other !== dropdown).forEach((other) => setDropdown(other, false));
  };

  const setNavigation = (open) => {
    open = open && !desktop.matches;
    if (open) {
      header.dispatchEvent(new CustomEvent('header:panel-open', { detail: 'menu' }));
      showHeader();
      updateHeaderHeight();
    }
    menu.menuOpen = open;
    document.documentElement.classList.toggle('has-mobile-menu', open);
    if (open) navigation.scrollTop = 0;
    if (!open) {
      dropdowns.forEach((dropdown) => setDropdown(dropdown, false));
      navigation.scrollTop = 0;
    }
  };
  menu.setNavigation = setNavigation;

  header.addEventListener('header:panel-open', (event) => {
    if (event.detail !== 'menu') setNavigation(false);
  }, { signal });
  dismissOnOutsideClick({
    signal,
    isOpen: () => menu.menuOpen,
    contains: (target) => navigation.contains(target) || menuToggle.contains(target)
      || Boolean(target.closest('[data-search-toggle], .language-trigger, .language-option')),
    close: () => {
      setNavigation(false);
      showHeader();
    },
  });
  document.addEventListener('turbo:before-render', () => setNavigation(false), { signal });

  dropdowns.forEach((dropdown) => {
    const { element, trigger, panel } = dropdown;
    const cancelClose = () => {
      clearTimeout(dropdown.closeTimer);
      dropdown.closeTimer = null;
    };
    trigger.addEventListener('click', () => {
      setDropdown(dropdown, panel.hidden || dropdown.openedByHover);
    }, { signal });
    const scheduleClose = () => {
      if (!desktop.matches || !hover.matches) return;
      cancelClose();
      dropdown.closeTimer = setTimeout(() => setDropdown(dropdown, false), 200);
    };
    // Giữ menu mở khi chuột đi qua khoảng trống từ nhãn xuống bảng danh sách.
    document.addEventListener('pointermove', (event) => {
      if (!desktop.matches || !hover.matches || event.pointerType !== 'mouse' || panel.hidden) return;
      const menuBounds = element.getBoundingClientRect();
      const panelBounds = panel.getBoundingClientRect();
      const inside = (bounds) => event.clientX >= bounds.left && event.clientX <= bounds.right
        && event.clientY >= bounds.top && event.clientY <= bounds.bottom;
      const inBridge = event.clientX >= Math.min(menuBounds.left, panelBounds.left)
        && event.clientX <= Math.max(menuBounds.right, panelBounds.right)
        && event.clientY >= menuBounds.bottom && event.clientY <= panelBounds.top;
      if (inside(menuBounds) || inside(panelBounds) || inBridge) cancelClose();
      else if (!dropdown.closeTimer) scheduleClose();
    }, { signal });
    element.addEventListener('mouseenter', () => {
      cancelClose();
      if (desktop.matches && hover.matches && panel.hidden) setDropdown(dropdown, true, true);
    }, { signal });
    element.addEventListener('mouseleave', scheduleClose, { signal });
    panel.addEventListener('mouseenter', cancelClose, { signal });
    panel.addEventListener('mouseleave', scheduleClose, { signal });
    element.addEventListener('focusout', (event) => {
      if (desktop.matches && !element.contains(event.relatedTarget)) setDropdown(dropdown, false);
    }, { signal });
    trigger.addEventListener('keydown', (event) => {
      if (event.key !== 'ArrowDown') return;
      event.preventDefault();
      setDropdown(dropdown, true);
      panel.querySelector('a')?.focus();
    }, { signal });
  });
  navigation.addEventListener('click', (event) => {
    const link = event.target.closest('a[href]');
    if (!link || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey
      || link.hasAttribute('download') || (link.target && link.target !== '_self')) return;

    const destination = new URL(link.href);
    const samePage = destination.origin === location.origin
      && destination.pathname === location.pathname && destination.search === location.search;

    // Placeholder links and the current page should not restart navigation.
    if (link.getAttribute('href') === '#' || (samePage && !destination.hash)) {
      event.preventDefault();
    }
    setNavigation(false);
  }, { signal });
  document.addEventListener('pointerdown', (event) => {
    // Mobile: kéo ở vùng đệm hoặc thanh cuộn không được đóng dropdown.
    if (desktop.matches) dropdowns.forEach((dropdown) => {
      if (!dropdown.element.contains(event.target)) setDropdown(dropdown, false);
    });
    if (desktop.matches && !header.contains(event.target)) setNavigation(false);
  }, { signal });
  header.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    const openDropdown = dropdowns.find((dropdown) => !dropdown.panel.hidden);
    if (openDropdown) {
      setDropdown(openDropdown, false);
      openDropdown.trigger.focus();
    } else if (menu.menuOpen) {
      setNavigation(false);
      menuToggle.focus();
    }
  }, { signal });
  desktop.addEventListener('change', () => {
    menu.isDesktop = desktop.matches;
    setNavigation(false);
  }, { signal });

  return () => {
    controller.abort();
    headerObserver.disconnect();
    cancelAnimationFrame(scrollFrame);
    setNavigation(false);
  };
}
