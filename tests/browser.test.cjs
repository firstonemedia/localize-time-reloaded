const { test } = require('node:test');
const assert = require('node:assert/strict');
const vm = require('node:vm');
const fs = require('node:fs');
const path = require('node:path');
const script = fs.readFileSync(path.join(__dirname, '../assets/localize-time.js'), 'utf8');

function run(data) {
  const element = { dataset: data, hidden: true, textContent: '' };
  let callback;
  const document = { readyState: 'complete', body: {}, querySelectorAll: () => [element] };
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
  const child = {nodeType: 1, matches: () => true, dataset: {timestamp: ts, offset: '-120'}, hidden: true};
  callback([{addedNodes: [child]}]);
  assert.equal(child.hidden, false);
});
