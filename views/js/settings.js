/**
 * @copyright 2026 Tecnoacquisti.com
 * @license MIT
 */
(() => {
  const setup = () => {
    const sizes = document.querySelector('input[name="SP_SIZES"]');
    if (!sizes || !window.searchProtectLimits) {
      return;
    }
    const {form} = sizes;
    const {elements} = form;
    form.noValidate = false;
    Object.entries(window.searchProtectLimits).forEach(([name, [min, max]]) => {
      const field = elements.namedItem(name);
      field.type = 'number';
      field.min = min;
      field.max = max;
      field.required = true;
    });
    sizes.required = true;
    sizes.maxLength = 47;
    const validate = () => {
      const values = sizes.value.split(',');
      const valid = values.length <= 12 && new Set(values).size === values.length
        && values.every((item) => /^[1-9]\d{0,2}$/.test(item)
          && Number(item) <= Number(elements.SP_SIZE_LIMIT.value));
      sizes.setCustomValidity(valid ? '' : window.searchProtectSizeError);
      elements.SP_STATS.setCustomValidity(elements.SP_MODE.value === 'monitor'
        && elements.SP_STATS.value !== '1' ? window.searchProtectStatsError : '');
    };
    form.addEventListener('input', validate);
    form.addEventListener('change', validate);
    validate();
  };
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', setup);
  } else {
    setup();
  }
})();
