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
  const timers = new Set();
  let timerId;
  function countdown(element) {
    const target = Number(element.dataset.countdown);
    if (!element.dataset.countdown || !Number.isFinite(target)) return false;
    let remaining = Math.max(0, Math.ceil(target - Date.now() / 1000));
    const expired = remaining === 0;
    if (expired) element.textContent = ' — ' + (element.dataset.ended || 'Event time reached');
    else {
      const parts = [];
      for (const [unit, size] of [['day', 86400], ['hour', 3600], ['minute', 60], ['second', 1]]) {
        const value = Math.floor(remaining / size);
        remaining %= size;
        if (value || parts.length || unit === 'second') parts.push(new Intl.NumberFormat(undefined, {style: 'unit', unit, unitDisplay: 'short'}).format(value));
      }
      element.textContent = ' — ' + parts.join(' ');
    }
    element.hidden = false;
    return !expired;
  }
  function track(element) {
    if (timers.has(element) || !countdown(element)) return;
    timers.add(element);
    if (timerId === undefined) timerId = setInterval(() => {
      for (const item of timers) if (!item.isConnected || !countdown(item)) timers.delete(item);
      if (!timers.size) { clearInterval(timerId); timerId = undefined; }
    }, 1000);
  }
  function localize(element) {
    const data = element.dataset;
    const seconds = Number(data.timestamp);
    const offset = Number(data.offset);
    if (!data.timestamp || !Number.isFinite(seconds) || !Number.isFinite(offset)) return;
    const date = new Date(seconds * 1000);
    if (!Number.isFinite(date.getTime())) return;
    const end = data.end ? new Date(Number(data.end) * 1000) : null;
    if (end && (!Number.isFinite(end.getTime()) || end < date)) return;
    if (data.showSame !== 'yes' && date.getTimezoneOffset() === offset && (!end || end.getTimezoneOffset() === Number(data.endOffset))) return;
    const format = Object.hasOwn(options, data.format) ? data.format : 'legacy';
    try {
      const cycle = data.hourCycle === '12' ? 'h12' : data.hourCycle === '24' ? 'h23' : '';
      const key = `${format}:${cycle}`;
      if (!formatters.has(key)) formatters.set(key, new Intl.DateTimeFormat(undefined, {...options[format], ...(cycle ? {hourCycle: cycle} : {})}));
      const formatter = formatters.get(key);
      const value = end ? `${formatter.format(date)} – ${formatter.format(end)}` : formatter.format(date);
      element.textContent = (data.before ?? ' (') + value + (data.after ?? ')');
      element.hidden = false;
    } catch (_) {
      // Keep the original event time visible if browser formatting is unavailable.
    }
  }
  function scan(root) {
    if (root.nodeType === 1 && root.matches(selector)) localize(root);
    root.querySelectorAll?.(selector).forEach(localize);
    if (root.nodeType === 1 && root.matches('.ltr-countdown[data-countdown]')) track(root);
    root.querySelectorAll?.('.ltr-countdown[data-countdown]').forEach(track);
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
