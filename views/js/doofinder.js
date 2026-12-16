/**
 * @copyright 2026 Tecnoacquisti.com
 * @license MIT
 */
(() => {
  const config = window.searchProtectDoofinder;
  if (!config || !window.URLSearchParams) {
    return;
  }

  const selector = 'input[name="s"], input[name="search_query"]';
  const valid = (term) => typeof term === 'string' && term.trim().length > 0
    && Array.from(term).length <= config.maxLength && !/[\x00-\x1f\x7f<>]/.test(term);
  const iqitPath = /\/module\/iqitsearch\/(?:module-iqitsearch-)?searchiqit\/?$/;
  const localForm = (input) => {
    if (!(input instanceof HTMLInputElement) || !input.matches(selector)
      || !input.form || input.form.method !== 'get') {
      return false;
    }
    const url = new URL(input.form.action, document.baseURI);
    if (url.origin !== window.location.origin) {
      return false;
    }
    const pages = window.prestashop && window.prestashop.urls && window.prestashop.urls.pages;
    return iqitPath.test(url.pathname)
      || (pages && pages.search && url.href === new URL(pages.search, document.baseURI).href)
      || input.form.querySelector('input[name="controller"][value="search"]') !== null;
  };

  const widgetSelector = '#search_widget, #search-widget-mobile, .search-widget';
  let source;
  let visible = false;
  let confirmed = '';
  let touched = false;
  const reset = () => {
    visible = false;
    confirmed = '';
  };
  document.addEventListener('input', ({target}) => {
    if (target instanceof HTMLInputElement && target.matches(selector)) {
      confirmed = '';
      source = null;
    }
    if (localForm(target)) {
      touched = true;
      source = target;
    }
  }, true);
  document.addEventListener('doofinder.show', () => { visible = true; });
  window.addEventListener('pagehide', reset);
  document.addEventListener('doofinder.hide', reset);
  document.addEventListener('doofinder.layer.hide', reset);
  document.addEventListener('doofinder.layer.error', reset);
  document.addEventListener('doofinder.layer.search', ({detail}) => {
    if (source && detail && valid(detail.query) && source.value === detail.query) {
      confirmed = detail.query;
    }
  });

  // Preserve native submission unless the layer handled this exact query.
  const handled = () => visible && confirmed && source && source.isConnected
    && source.value === confirmed && localForm(source);
  document.addEventListener('submit', (event) => {
    if (handled() && event.target === source.form && !event.defaultPrevented) {
      event.preventDefault();
    }
  }, true);

  const jq = window.jQuery;
  if (config.skipIqit && jq && typeof jq.ajaxPrefilter === 'function') {
    jq.ajaxPrefilter((options, original, request) => {
      if (!handled() || options.type.toUpperCase() !== 'POST') {
        return;
      }
      const widget = source.closest(widgetSelector);
      let url;
      try {
        url = new URL(options.url, document.baseURI);
      } catch {
        return;
      }
      const data = original.data || {};
      if (widget && url.origin === window.location.origin
        && iqitPath.test(url.pathname) && !url.search
        && url.pathname === new URL(source.form.action).pathname
        && data.s === confirmed && data.ajax === true && data.resultsPerPage === 10
        && Object.keys(data).length === 3) {
        request.abort();
      }
    });
  }

  // Direct links have already passed the normal server-side search checks.
  if (!config.openKeyword || window.location.hash) {
    return;
  }
  const params = new URLSearchParams(window.location.search);
  const term = params.get('s') || params.get('search_query');
  if (!valid(term)) {
    return;
  }
  const open = () => {
    if (touched || visible || document.activeElement !== document.body) {
      return;
    }
    const input = Array.from(document.querySelectorAll(selector)).find((candidate) =>
      localForm(candidate) && !candidate.disabled && candidate.getClientRects().length);
    if (input) {
      input.value = term;
      input.dispatchEvent(new Event('input', {bubbles: true}));
    }
  };
  if (window.DoofinderStarted) {
    open();
  } else {
    document.addEventListener('doofinder.ready', open, {once: true});
  }
})();
