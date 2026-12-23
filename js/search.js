/* Full-screen search: opens from the header icon, filters a per-language index as you type.
   Pages, posts, wiki documents and wiki guides only. The index is built in inc/search.php. */
(function () {
  const TEXT = {
    en: {
      title: 'Search', hint: 'Type to search', close: 'Close search', clear: 'Clear search', clearShort: 'Clear', popular: 'Popular searches', filter: 'Filter results',
      all: 'All', page: 'Pages', post: 'News', doc: 'Documents', wiki: 'Wiki', pageOne: 'Page', postOne: 'News', docOne: 'Document', wikiOne: 'Wiki',
      loading: 'Loading…', more: 'Show more', download: 'Download', newTab: 'opens in a new tab',
      count: n => n === 1 ? '1 result' : n + ' results', near: 'No exact match. These are the closest results.',
      none: q => 'Nothing found for “' + q + '”', noneHelp: 'Check the spelling, use fewer words or try one of these:',
      failed: 'Search could not load.', retry: 'Open the search page',
      lang: {Albanian: 'Albanian', English: 'English', German: 'German'},
      chips: ['YEA! Awards', 'AfterSchool', 'Code Week', 'CV Builder', 'Erasmus+', 'Scholarships', 'Business plan']
    },
    sq: {
      title: 'Kërko', hint: 'Shkruaj për të kërkuar', close: 'Mbyll kërkimin', clear: 'Fshi kërkimin', clearShort: 'Fshi', popular: 'Kërkime të shpeshta', filter: 'Filtro rezultatet',
      all: 'Të gjitha', page: 'Faqe', post: 'Lajme', doc: 'Dokumente', wiki: 'Wiki', pageOne: 'Faqe', postOne: 'Lajm', docOne: 'Dokument', wikiOne: 'Wiki',
      loading: 'Po ngarkohet…', more: 'Shfaq më shumë', download: 'Shkarko', newTab: 'hapet në skedë të re',
      count: n => n === 1 ? '1 rezultat' : n + ' rezultate', near: 'Nuk ka përputhje të saktë. Këto janë rezultatet më të afërta.',
      none: q => 'Asgjë nuk u gjet për “' + q + '”', noneHelp: 'Kontrollo shkrimin, përdor më pak fjalë ose provo një nga këto:',
      failed: 'Kërkimi nuk u ngarkua.', retry: 'Hap faqen e kërkimit',
      lang: {Albanian: 'Shqip', English: 'Anglisht', German: 'Gjermanisht'},
      chips: ['YEA! Awards', 'Afterschool', 'Code Week', 'CV Builder', 'Erasmus+', 'Bursat', 'Plani i biznesit']
    },
    de: {
      title: 'Suche', hint: 'Suchbegriff eingeben', close: 'Suche schließen', clear: 'Eingabe löschen', clearShort: 'Löschen', popular: 'Beliebte Suchen', filter: 'Ergebnisse filtern',
      all: 'Alle', page: 'Seiten', post: 'News', doc: 'Dokumente', wiki: 'Wiki', pageOne: 'Seite', postOne: 'News', docOne: 'Dokument', wikiOne: 'Wiki',
      loading: 'Wird geladen…', more: 'Mehr anzeigen', download: 'Herunterladen', newTab: 'öffnet in neuem Tab',
      count: n => n === 1 ? '1 Ergebnis' : n + ' Ergebnisse', near: 'Kein genauer Treffer. Das sind die ähnlichsten Ergebnisse.',
      none: q => 'Nichts gefunden für „' + q + '“', noneHelp: 'Prüfe die Schreibweise, nutze weniger Wörter oder probiere:',
      failed: 'Die Suche konnte nicht geladen werden.', retry: 'Suchseite öffnen',
      lang: {Albanian: 'Albanisch', English: 'Englisch', German: 'Deutsch'},
      chips: ['YEA! Awards', 'Afterschool', 'Code Week', 'CV Builder', 'Erasmus+', 'Stipendien', 'Businessplan']
    }
  };
  const TYPES = ['page', 'post', 'doc', 'wiki'];
  const STOP = new Set('a an and the of for to in on at how what is i my e te dhe ne me per nga si une nje i der die das und fur von zu im ein eine wie ist'.split(' '));
  const PAGE_SIZE = 8;

  /* ---------- Matching ---------- */

  // Keeps the length of the text, so positions also work for highlighting.
  function fold(text) {
    let out = '';
    for (let i = 0; i < text.length; i++) {
      const c = text[i] === 'ß' ? 's' : (text[i].normalize('NFD')[0].toLowerCase()[0] || ' ');
      out += /[\p{L}\p{N}]/u.test(c) || /[\uD800-\uDFFF]/.test(c) ? c : ' ';
    }
    return out;
  }
  const words = text => fold(text).split(' ').filter(Boolean);
  function sharedStart(a, b) { let i = 0; while (i < a.length && a[i] === b[i]) i++; return i; }
  // Same word with another ending: bursa/bursat, Stipendium/Stipendien.
  function sameStem(a, b) {
    return a.length > 4 && b.length > 4 && Math.abs(a.length - b.length) < 4 && sharedStart(a, b) >= Math.max(4, Math.min(a.length, b.length) - 2);
  }
  // One typing mistake for short words, two for long ones. Swapped letters count as one.
  function typo(a, b) {
    const max = a.length > 7 ? 2 : 1;
    if (a.length < 4 || a[0] !== b[0] || Math.abs(a.length - b.length) > max) return false;
    let before = [], last = Array.from({length: b.length + 1}, (_, i) => i);
    for (let i = 1; i <= a.length; i++) {
      const row = [i];
      for (let j = 1; j <= b.length; j++) {
        row[j] = Math.min(last[j] + 1, row[j - 1] + 1, last[j - 1] + (a[i - 1] === b[j - 1] ? 0 : 1));
        if (i > 1 && j > 1 && a[i - 1] === b[j - 2] && a[i - 2] === b[j - 1]) row[j] = Math.min(row[j], before[j - 2] + 1);
      }
      before = last; last = row;
    }
    return last[b.length] <= max;
  }
  function prepare(items) {
    const year = new Date().getFullYear();
    return items.map(item => ({
      item,
      title: ' ' + words(item.t).join(' '), titleWords: words(item.t),
      other: words(item.k || ''), keys: words(item.q || ''), summary: ' ' + fold(item.x || ''), body: ' ' + fold(item.b || ''),
      base: (item.y === 'page' ? 14 : 0) + (item.w === 2 ? 35 : item.w ? 10 : 0) + (item.d ? Math.max(0, 8 - 2 * (year - Number(item.d.slice(0, 4)))) : 0)
    }));
  }
  function scoreWord(word, entry, loose) {
    let best = 0;
    for (const t of entry.titleWords) {
      if (t === word) best = 100;
      else if (t.startsWith(word) && t.length - word.length < 3 && word.length > 3) best = Math.max(best, 94);
      if (best > 90) continue;
      if (t.startsWith(word)) best = Math.max(best, 82);
      else if (sameStem(word, t)) best = Math.max(best, 62);
      else if (loose && typo(word, t)) best = Math.max(best, 40);
    }
    if (best < 45 && word.length > 2 && entry.title.includes(word)) best = 45;
    for (const o of entry.other) {
      if (o === word) best = Math.max(best, 66);
      else if (o.startsWith(word)) best = Math.max(best, 52);
      else if (sameStem(word, o)) best = Math.max(best, 40);
      else if (loose && typo(word, o)) best = Math.max(best, 26);
    }
    // Search words only lift the main pages; on documents they are a description.
    const main = entry.item.w === 2;
    for (const k of entry.keys) {
      if (k === word) best = Math.max(best, main ? 130 : 44);
      else if (word.length > 2 && k.startsWith(word)) best = Math.max(best, main ? 90 : 30);
      else if (sameStem(word, k)) best = Math.max(best, main ? 60 : 24);
      else if (loose && main && typo(word, k)) best = Math.max(best, 34);
    }
    if (best) return best;
    if (entry.summary.includes(' ' + word)) return 26;
    if (word.length > 1 && entry.body.includes(' ' + word)) return 18;
    if (word.length > 5 && (entry.summary + entry.body).includes(' ' + word.slice(0, -2))) return 10;
    return 0;
  }
  function find(entries, query) {
    const all = words(query);
    const useful = all.filter(w => !STOP.has(w));
    const list = useful.length ? useful : all;
    if (!list.length) return {results: [], near: false};
    const phrase = ' ' + all.join(' ');
    const run = (loose, every) => entries.map(entry => {
      const scores = list.map(w => every || w.length > 2 ? scoreWord(w, entry, loose) : 0);
      const hits = scores.filter(Boolean).length;
      if (!hits || (every && hits < list.length)) return null;
      let score = scores.reduce((a, b) => a + b, 0) / list.length + entry.base;
      if (entry.title.replace(/^ yea(?= )/, '').startsWith(phrase)) score += 60; else if (entry.title.includes(phrase)) score += 30;
      return {item: entry.item, score};
    }).filter(Boolean).sort((a, b) => b.score - a.score || (b.item.d || '').localeCompare(a.item.d || ''));
    let results = run(false, true);
    if (results.length) return {results, near: false};
    results = run(true, true);
    if (!results.length && list.length > 1) results = run(true, false);
    return {results, near: results.length > 0};
  }
  // Marks the start of words that match, as [start, end] pairs.
  function ranges(text, query) {
    const folded = ' ' + fold(text), found = [];
    for (const word of words(query).filter(w => !STOP.has(w))) {
      const stem = word.length > 5 && !folded.includes(' ' + word) ? word.slice(0, -2) : word;
      for (let at = folded.indexOf(' ' + stem); at !== -1; at = folded.indexOf(' ' + stem, at + 1)) found.push([at, at + stem.length]);
    }
    return found.sort((a, b) => a[0] - b[0]).reduce((out, r) => {
      const last = out[out.length - 1];
      if (last && r[0] <= last[1]) last[1] = Math.max(last[1], r[1]); else out.push(r);
      return out;
    }, []);
  }
  function snippet(item, query) {
    const summary = item.x || '';
    if (!item.b || ranges(summary, query).length || ranges(item.t, query).length) return summary;
    const hit = ranges(item.b, query)[0];
    if (!hit) return summary;
    let from = Math.max(0, hit[0] - 60);
    if (from) from = item.b.indexOf(' ', from) + 1;
    const end = Math.min(item.b.length, from + 170);
    return (from ? '…' : '') + item.b.slice(from, end).trim() + (end < item.b.length ? '…' : '');
  }

  if (typeof module !== 'undefined' && module.exports) { module.exports = {fold, prepare, find, ranges, snippet, TEXT}; return; }

  /* ---------- Overlay ---------- */

  const opener = document.querySelector('.yea-search-open');
  const config = window.yeaSearch;
  if (!opener || !config || typeof HTMLDialogElement === 'undefined') return;
  const lang = TEXT[document.documentElement.lang.slice(0, 2)] ? document.documentElement.lang.slice(0, 2) : 'sq';
  const text = TEXT[lang];
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
  const el = (tag, props = {}, ...children) => {
    const node = Object.assign(document.createElement(tag), props);
    node.append(...children.filter(child => child != null));
    return node;
  };
  const ICONS = {
    page: 'M7 3.5h7l4 4v13H7zM14 3.5v4h4M10 12h5M10 15.5h5',
    post: 'M4 5.5h13v13H6a2 2 0 0 1-2-2zM17 9.5h3v7a2 2 0 0 1-2 2M7.5 9h6M7.5 12.5h6M7.5 15.5h4',
    doc: 'M12 4v10M8 10.5l4 4 4-4M5 19.5h14',
    wiki: 'M12 6.5c-2-1.6-4.6-2-8-2v13c3.400 0 6 .4 8 2 2-1.600 4.600-2 8-2v-13c-3.400 0-6 .4-8 2zM12 6.500v13'
  };
  function icon(path) {
    const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    svg.setAttribute('viewBox', '0 0 24 24'); svg.setAttribute('aria-hidden', 'true');
    const p = document.createElementNS('http://www.w3.org/2000/svg', 'path');
    p.setAttribute('d', path); svg.append(p);
    return svg;
  }

  let entries = null, loading = null, dialog = null, ui = {}, type = 'all', shown = PAGE_SIZE, closing = false;

  function load() {
    if (!loading) {
      loading = fetch(config.index + (config.index.includes('?') ? '&' : '?') + 'lang=' + lang, {credentials: 'omit'})
        .then(r => { if (!r.ok) throw new Error(r.status); return r.json(); })
        .then(data => { entries = prepare(data.items); })
        .catch(error => { loading = null; throw error; });
    }
    return loading;
  }

  function marked(value, query) {
    const out = document.createDocumentFragment();
    let at = 0;
    for (const [from, to] of ranges(value, query)) {
      out.append(value.slice(at, from), el('mark', {textContent: value.slice(from, to)}));
      at = to;
    }
    out.append(value.slice(at));
    return out;
  }
  function details(item) {
    if (item.y === 'doc') {
      const [format, language, size, year] = item.m || [];
      return [text.docOne, format, text.lang[language] || language, year, size].filter(Boolean).join(' · ');
    }
    if (item.y === 'post' && item.d) {
      return text.postOne + ' · ' + new Intl.DateTimeFormat(lang, {day: 'numeric', month: 'long', year: 'numeric', timeZone: 'UTC'}).format(new Date(item.d));
    }
    return text[item.y + 'One'];
  }
  function row(item, query) {
    const outside = item.y === 'doc' ? Boolean(item.v) : item.y === 'wiki';
    const link = el('a', {className: 'yea-search-link', href: item.v || item.u}, marked(item.t, query));
    if (outside) {
      link.target = '_blank'; link.rel = 'noopener';
      link.append(el('span', {className: 'yea-search-sr', textContent: ' (' + text.newTab + ')'}));
    }
    const summary = item.y === 'page' || item.y === 'post' ? snippet(item, query) : '';
    const tile = el('span', {className: 'yea-search-icon'}, icon(ICONS[item.y]));
    const main = el('div', {className: 'yea-search-main'}, link,
      summary ? el('p', {className: 'yea-search-summary'}, marked(summary, query)) : null,
      el('p', {className: 'yea-search-meta', textContent: details(item)}));
    const get = item.y === 'doc' ? el('a', {className: 'yea-search-get', href: item.u, textContent: text.download}) : null;
    if (get) get.setAttribute('aria-label', text.download + ': ' + item.t);
    return el('li', {className: 'yea-search-row'}, tile, main, get);
  }
  function chips(label) {
    const list = el('ul', {className: 'yea-search-chips'});
    list.setAttribute('aria-label', label);
    text.chips.forEach((name, i) => {
      const chip = el('button', {type: 'button', textContent: name});
      chip.style.setProperty('--i', i);
      chip.addEventListener('click', () => { ui.input.value = name; type = 'all'; shown = PAGE_SIZE; render(); ui.input.focus(); });
      list.append(el('li', {}, chip));
    });
    return list;
  }
  function render() {
    const query = ui.input.value.trim();
    dialog.classList.toggle('has-query', Boolean(query));
    ui.clear.hidden = !ui.input.value;
    ui.output.replaceChildren(); ui.tabs.replaceChildren();
    if (!query) { ui.status.textContent = ''; ui.suggest.hidden = false; return; }
    ui.suggest.hidden = true;
    if (!entries) {
      ui.status.textContent = text.loading;
      load().then(render, () => {
        ui.status.textContent = text.failed + ' ';
        ui.status.append(el('a', {href: opener.href.replace(/s=[^&]*/, 's=' + encodeURIComponent(ui.input.value.trim())), textContent: text.retry}));
      });
      return;
    }
    const {results, near} = find(entries, query);
    if (!results.length) {
      ui.status.textContent = text.none(query);
      ui.output.append(el('p', {className: 'yea-search-help', textContent: text.noneHelp}), chips(text.popular));
      return;
    }
    const counts = Object.fromEntries(TYPES.map(t => [t, results.filter(r => r.item.y === t).length]));
    if (type !== 'all' && !counts[type]) type = 'all';
    const tabs = ['all', ...TYPES.filter(t => counts[t])];
    if (tabs.length > 2) tabs.forEach(t => {
      const tab = el('button', {type: 'button', textContent: text[t]}, el('span', {textContent: t === 'all' ? results.length : counts[t]}));
      tab.setAttribute('aria-pressed', String(t === type));
      tab.addEventListener('click', () => {
        type = t; shown = PAGE_SIZE; render();
        ui.tabs.querySelector('[aria-pressed="true"]').focus();
      });
      ui.tabs.append(tab);
    });
    const list = type === 'all' ? results : results.filter(r => r.item.y === type);
    ui.status.textContent = near ? text.near : text.count(list.length);
    ui.output.append(el('ul', {className: 'yea-search-list'}, ...list.slice(0, shown).map(r => row(r.item, query))));
    if (list.length > shown) {
      const more = el('button', {type: 'button', className: 'yea-search-more', textContent: text.more});
      more.addEventListener('click', () => {
        const next = shown; shown += 12; render();
        ui.output.querySelectorAll('.yea-search-link')[next].focus();
      });
      ui.output.append(more);
    }
  }

  function build() {
    const input = el('input', {type: 'text', id: 'yea-search-input', placeholder: text.hint, autocomplete: 'off', spellcheck: false, maxLength: 80, enterKeyHint: 'search'});
    input.setAttribute('autocapitalize', 'none');
    ui = {
      input,
      clear: el('button', {type: 'button', className: 'yea-search-clear', textContent: text.clearShort, hidden: true}),
      status: el('p', {className: 'yea-search-status'}),
      tabs: el('div', {className: 'yea-search-tabs'}),
      suggest: chips(text.popular),
      output: el('div', {className: 'yea-search-output'}),
      close: el('button', {type: 'button', className: 'yea-search-close'})
    };
    ui.clear.setAttribute('aria-label', text.clear);
    ui.status.setAttribute('role', 'status');
    ui.tabs.setAttribute('role', 'group'); ui.tabs.setAttribute('aria-label', text.filter);
    ui.close.setAttribute('aria-label', text.close);
    const cross = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    cross.setAttribute('viewBox', '0 0 24 24'); cross.setAttribute('aria-hidden', 'true');
    cross.innerHTML = '<circle cx="10.5" cy="10.5" r="6.5" pathLength="1"/><path class="a" d="m6 6 12 12"/><path class="b" d="M18 6 6 18"/>';
    ui.close.append(cross);
    dialog = el('dialog', {className: 'yea-search', lang}, ui.close,
      el('div', {className: 'yea-search-inner'},
        el('form', {className: 'yea-search-field', noValidate: true},
          el('label', {className: 'yea-search-sr', htmlFor: input.id, textContent: text.title}), input, ui.clear),
        ui.suggest, el('div', {className: 'yea-search-bar'}, ui.status, ui.tabs), ui.output));
    dialog.setAttribute('aria-label', text.title);
    dialog.setAttribute('translate', 'no');
    document.body.append(dialog);

    input.addEventListener('input', () => { shown = PAGE_SIZE; render(); });
    ui.clear.addEventListener('click', () => { input.value = ''; type = 'all'; render(); input.focus(); });
    ui.close.addEventListener('click', close);
    dialog.addEventListener('cancel', e => { e.preventDefault(); close(); });
    dialog.querySelector('form').addEventListener('submit', e => {
      e.preventDefault();
      const first = ui.output.querySelector('.yea-search-link');
      if (window.matchMedia('(pointer: coarse)').matches) input.blur(); else if (first) first.focus();
    });
    dialog.addEventListener('keydown', e => {
      if (e.key !== 'ArrowDown' && e.key !== 'ArrowUp') return;
      const links = [...ui.output.querySelectorAll('.yea-search-link')];
      const at = links.indexOf(document.activeElement);
      if (at === -1 && document.activeElement !== input) return;
      const next = e.key === 'ArrowDown' ? at + 1 : at - 1;
      if (next >= links.length || next < -1) return;
      e.preventDefault();
      if (next === -1) input.focus(); else links[next].focus();
    });
    // A click on a result of this page (or a restored page) must not leave the overlay open.
    window.addEventListener('pageshow', e => { if (e.persisted && dialog.open) finish(); });
  }
  function open() {
    if (dialog && dialog.open) return;
    if (!dialog) build();
    const box = opener.getBoundingClientRect();
    dialog.style.setProperty('--x', box.left + box.width / 2 + 'px');
    dialog.style.setProperty('--y', box.top + box.height / 2 + 'px');
    const bar = window.innerWidth - document.documentElement.clientWidth;
    document.documentElement.style.setProperty('--yea-search-gap', bar + 'px');
    document.documentElement.classList.add('yea-search-active');
    dialog.classList.remove('is-closing');
    dialog.showModal();
    ui.input.focus();
    ui.input.select();
    load().catch(() => {});
    render();
  }
  function finish() {
    closing = false;
    dialog.classList.remove('is-closing');
    if (dialog.open) dialog.close();
    document.documentElement.classList.remove('yea-search-active');
    opener.focus({preventScroll: true});
  }
  function close() {
    if (closing) return;
    if (reduced.matches) { finish(); return; }
    closing = true;
    dialog.classList.add('is-closing');
    window.setTimeout(finish, 320);
  }

  opener.setAttribute('role', 'button');
  opener.setAttribute('aria-haspopup', 'dialog');
  opener.setAttribute('aria-keyshortcuts', '/');
  opener.addEventListener('click', e => {
    if (e.ctrlKey || e.metaKey || e.shiftKey) return;
    e.preventDefault(); open();
  });
  opener.addEventListener('keydown', e => { if (e.key === ' ') { e.preventDefault(); open(); } });
  opener.addEventListener('pointerenter', () => load().catch(() => {}), {once: true});
  document.addEventListener('keydown', e => {
    const typing = e.target.closest && e.target.closest('input, textarea, select, [contenteditable="true"]');
    const slash = e.key === '/' && !typing && !e.ctrlKey && !e.metaKey && !e.altKey;
    const k = e.key.toLowerCase() === 'k' && (e.metaKey || e.ctrlKey) && !e.shiftKey && !e.altKey;
    if ((!slash && !k) || document.querySelector('dialog[open]')) return;
    e.preventDefault(); open();
  });
})();
