const {test} = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const {JSDOM} = require('jsdom');
const file = path.join(__dirname, '../js/search.js');
const {fold, prepare, find, ranges, snippet, TEXT} = require(file);
const items = [
  {y: 'page', t: 'YEA! Scholarships', u: '/scholarships/', x: 'Support for students', b: 'Apply before April', k: 'Bursat e YEA! Stipendien von YEA!', q: 'bursa Stipendium', w: 2},
  {y: 'page', t: 'HACKTOBER FEST', u: '/hacktober/', x: '', b: 'Build an MVP', k: '', q: 'hackathon', w: 2},
  {y: 'post', t: 'Workshop në Shkodër', u: '/w/', d: '2024-02-01', x: '<img src=x onerror=alert(1)>', b: 'We met at the youth centre and talked about scholarships for a long time', k: ''},
  {y: 'doc', t: 'Business Plan Template', u: 'https://github.com/YEA-Codecademy/x.docx', k: 'Plani i biznesit', q: '', m: ['Word', 'Albanian', '66 KB', '2026']},
  {y: 'doc', t: 'Awards info', u: 'https://github.com/YEA-Codecademy/x.pdf', v: 'https://yea-codecademy.github.io/x.pdf', k: '', q: '', m: ['PDF', 'English', '1 MB', '2025']}
];
const top = (q, list = items) => { const r = find(prepare(list), q).results[0]; return r && r.item.t; };

test('finds words without accents, in other languages, with other endings and typos', () => {
  assert.equal(top('shkoder'), 'Workshop në Shkodër');
  assert.equal(top('stipendium'), 'YEA! Scholarships');
  assert.equal(top('bursa'), 'YEA! Scholarships');
  assert.equal(top('hackathon'), 'HACKTOBER FEST');
  assert.equal(top('busines plan'), 'Business Plan Template');
  assert.equal(find(prepare(items), 'hakctober').near, true);
  assert.equal(top('zzqx'), undefined);
  assert.equal(top('!!!'), undefined);
});
test('a title match ranks above a text match', () => {
  const {results} = find(prepare(items), 'scholarships');
  assert.deepEqual(results.map(r => r.item.y), ['page', 'post']);
});
test('folding keeps positions for highlighting', () => {
  const text = 'Straße in Shkodër';
  assert.equal(fold(text).length, text.length);
  const [from, to] = ranges(text, 'shkoder')[0];
  assert.equal(text.slice(from, to), 'Shkodër');
  assert.match(snippet(items[2], 'scholarships'), /scholarships/);
});
test('every language has the same interface texts', () => {
  for (const lang of ['sq', 'de']) assert.deepEqual(Object.keys(TEXT[lang]).sort(), Object.keys(TEXT.en).sort());
});
test('overlay opens, searches, filters and closes without running HTML from content', async () => {
  const dom = new JSDOM('<html lang="en"><body><a class="yea-search-open" href="/en/?s=">x</a></body></html>', {url: 'https://example.test/en/', runScripts: 'outside-only', pretendToBeVisual: true});
  const w = dom.window, d = w.document;
  w.HTMLDialogElement.prototype.showModal = function () { this.open = true; };
  w.HTMLDialogElement.prototype.close = function () { this.open = false; };
  w.matchMedia = () => ({matches: true});
  w.yeaSearch = {index: 'https://example.test/wp-json/yea/v1/search-index'};
  let asked = '';
  w.fetch = async url => { asked = url; return {ok: true, json: async () => ({items})}; };
  w.eval(fs.readFileSync(file, 'utf8'));
  d.querySelector('.yea-search-open').click();
  const dialog = d.querySelector('dialog'), input = d.querySelector('#yea-search-input');
  assert.equal(dialog.open, true); assert.equal(d.activeElement, input);
  assert.match(asked, /lang=en$/);
  await new Promise(r => setTimeout(r, 10));
  const type = q => { input.value = q; input.dispatchEvent(new w.Event('input')); };
  type('workshop');
  assert.equal(d.querySelectorAll('.yea-search-row').length, 1);
  assert.equal(dialog.querySelector('img'), null);
  type('info');
  assert.equal(d.querySelector('.yea-search-link').href, items[4].v);
  assert.equal(d.querySelector('.yea-search-get').href, items[4].u);
  type('<b>nothing</b>zz');
  assert.match(d.querySelector('.yea-search-status').textContent, /Nothing found/);
  dialog.dispatchEvent(new w.Event('cancel', {cancelable: true}));
  assert.equal(dialog.open, false); assert.equal(d.activeElement.className, 'yea-search-open');
  dom.window.close();
});
