/* Based on Localize Time, Copyright 2014 JB Christy. Rewritten 2026. GPL-2.0-only. */
(() => {
  'use strict';
  const selector = '.localize_time_local[data-timestamp]';
  const options = {
    legacy: { year: 'numeric', month: 'numeric', day: 'numeric', hour: 'numeric', minute: '2-digit', second: '2-digit', timeZoneName: 'short' },
    short: { month: 'short', day: 'numeric', hour: 'numeric', minute: '2-digit', timeZoneName: 'short' },
    medium: { year: 'numeric', month: 'short', day: 'numeric', hour: 'numeric', minute: '2-digit', timeZoneName: 'short' },
    long: { year: 'numeric', month: 'long', day: 'numeric', hour: 'numeric', minute: '2-digit', timeZoneName: 'long' },
    full: { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', hour: 'numeric', minute: '2-digit', second: '2-digit', timeZoneName: 'long' },
  };
  const formatters = new Map();
  function localize(element) {
    const data = element.dataset;
    const seconds = Number(data.timestamp);
    const offset = Number(data.offset);
    if (!data.timestamp || !Number.isFinite(seconds) || !Number.isFinite(offset)) return;
    const date = new Date(seconds * 1000);
    if (!Number.isFinite(date.getTime())) return;
    if (data.showSame !== 'yes' && date.getTimezoneOffset() === offset) return;
    const format = Object.hasOwn(options, data.format) ? data.format : 'legacy';
    try {
      if (!formatters.has(format)) formatters.set(format, new Intl.DateTimeFormat(undefined, options[format]));
      element.textContent = (data.before ?? ' (') + formatters.get(format).format(date) + (data.after ?? ')');
      element.hidden = false;
    } catch (_) {
      // Keep the original event time visible if browser formatting is unavailable.
    }
  }
  function scan(root) {
    if (root.nodeType === 1 && root.matches(selector)) localize(root);
    root.querySelectorAll?.(selector).forEach(localize);
  }
  function start() {
    scan(document);
    if (typeof MutationObserver === 'function') {
      const observer = new MutationObserver(records => {
        for (const record of records) for (const node of record.addedNodes) if (node.nodeType === 1) scan(node);
      });
      observer.observe(document.body, { childList: true, subtree: true });
    }
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, { once: true });
  else start();
})();
