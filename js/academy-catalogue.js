/* Academy catalogue: filter programme cards by area. Without JS every card shows. */
(function () {
  document.querySelectorAll('[data-yea-catalogue]').forEach(function (root) {
    var bar = root.querySelector('.yea-catalogue-filters');
    if (!bar) return;
    var buttons = bar.querySelectorAll('button');
    var cards = root.querySelectorAll('.yea-programme-card');
    bar.hidden = false;
    bar.addEventListener('click', function (event) {
      var button = event.target.closest('button');
      if (!button) return;
      var sector = button.getAttribute('data-sector');
      buttons.forEach(function (b) { b.setAttribute('aria-pressed', b === button ? 'true' : 'false'); });
      cards.forEach(function (card) {
        card.hidden = !!sector && card.getAttribute('data-sector') !== sector;
      });
    });
  });
})();
