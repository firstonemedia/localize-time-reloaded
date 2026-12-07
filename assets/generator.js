/* GPL-2.0-only. Part of Localize Time Reloaded. */
(() => {
  'use strict';
  const root = document.getElementById('ltr-generator');
  if (!root) return;
  const result = document.getElementById('ltr-result');
  const fields = root.querySelectorAll('[data-ltr-field]');
  function update() {
    let start = '', attributes = [];
    for (const field of fields) {
      const key = field.dataset.ltrField;
      const value = field.value.trim();
      // Shortcode delimiters and quotes cannot be safely represented in attributes.
      if (/[\[\]"<>]/.test(value)) { result.value = ''; return; }
      if (key === 'start') start = value;
      else if (value) attributes.push(`${key}="${value}"`);
    }
    result.value = start ? `[localize_time${attributes.length ? ' ' + attributes.join(' ') : ''}]${start}[/localize_time]` : '';
  }
  root.addEventListener('input', update);
  root.addEventListener('change', update);
  document.getElementById('ltr-copy').addEventListener('click', async () => {
    result.select();
    try { await navigator.clipboard.writeText(result.value); } catch (_) { /* Text remains selected for manual copying. */ }
  });
  update();
})();
