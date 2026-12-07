const { test } = require('node:test');
const assert = require('node:assert/strict');
const vm = require('node:vm');
const fs = require('node:fs');
const path = require('node:path');
const script = fs.readFileSync(path.join(__dirname, '../assets/localize-time.js'), 'utf8');

function run(data) {
  const element = { dataset: data, hidden: true, textContent: '' };
  let callback;
  const document = { readyState: 'complete', body: {}, querySelectorAll: selector => selector.startsWith('.localize_time_local') ? [element] : [] };
  class Observer { constructor(fn) { callback = fn; } observe() {} }
  vm.runInNewContext(script, { document, MutationObserver: Observer, Intl, Date, Object, Map, Number });
  return { element, callback };
}
process.env.TZ = 'America/New_York';
const ts = String(Date.parse('2027-04-01T10:00:00Z') / 1000);
test('converts South African noon to New York morning', () => {
  const {element} = run({timestamp: ts, offset: '-120', format: 'medium'});
  assert.equal(element.hidden, false);
  assert.match(element.textContent, /6:00/);
});
test('suppresses identical offset', () => {
  assert.equal(run({timestamp: ts, offset: '240'}).element.hidden, true);
});
test('shows matching offset on request and respects empty wrappers', () => {
  const {element} = run({timestamp: ts, offset: '240', showSame: 'yes', before: '', after: ''});
  assert.equal(element.hidden, false);
  assert.doesNotMatch(element.textContent, /^\s*\(/);
});
test('rejects invalid timestamp', () => {
  assert.equal(run({timestamp: 'invalid', offset: '-120'}).element.hidden, true);
});
test('localizes dynamically inserted elements', () => {
  const {callback} = run({timestamp: ts, offset: '240'});
  const child = {nodeType: 1, matches: selector => selector.startsWith('.localize_time_local'), dataset: {timestamp: ts, offset: '-120'}, hidden: true};
  callback([{addedNodes: [child]}]);
  assert.equal(child.hidden, false);
});
test('formats ranges in 24-hour time across midnight', () => {
  const {element} = run({timestamp: ts, offset: '-120', end: String(Number(ts) + 18 * 3600), endOffset: '-120', format: 'medium', hourCycle: '24'});
  assert.match(element.textContent, /06:00/);
  assert.match(element.textContent, /00:00/);
  assert.match(element.textContent, /Apr 2/);
});
test('rejects reversed ranges', () => {
  assert.equal(run({timestamp: ts, offset: '-120', end: String(Number(ts) - 1)}).element.hidden, true);
});
test('supports a 12-hour clock preference', () => {
  assert.match(run({timestamp: ts, offset: '-120', hourCycle: '12'}).element.textContent, /AM/);
});
test('countdown stops once the start is reached', () => {
  const item = {dataset: {countdown: String(Math.floor(Date.now()/1000) - 5)}, hidden: true};
  const document = {readyState:'complete', body:{}, querySelectorAll: sel => sel.startsWith('.ltr-countdown') ? [item] : []};
  vm.runInNewContext(script, {document, Intl, Date, Object, Map, Number, Set});
  assert.equal(item.hidden, false);
  assert.match(item.textContent, /Event time reached/);
});
test('future countdown displays remaining time', () => {
  const item = {dataset: {countdown: String(Math.floor(Date.now()/1000) + 3600)}, hidden: true, isConnected: true};
  const document = {readyState:'complete', body:{}, querySelectorAll: sel => sel.startsWith('.ltr-countdown') ? [item] : []};
  let started = false;
  vm.runInNewContext(script, {document, Intl, Date, Object, Map, Number, Set, setInterval: () => {started=true; return 1;}, clearInterval: () => {}});
  assert.equal(item.hidden, false);
  assert.equal(started, true);
  assert.match(item.textContent, /hr|min/);
});
