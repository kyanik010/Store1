(function () {
  'use strict';

  window.switchGuideTab = function (target) {
    if (!target) return;
    var cards = document.querySelectorAll('.act-device-card');
    var panels = document.querySelectorAll('.act-panel');

    cards.forEach(function (card) {
      var cardTarget = card.getAttribute('data-target');
      card.classList.toggle('active', cardTarget === target);
    });

    var matched = false;
    panels.forEach(function (panel) {
      var isTarget = panel.id === 'panel-' + target;
      panel.classList.toggle('active', isTarget);
      if (isTarget) matched = true;
    });

    if (matched && window.history && window.history.replaceState) {
      try {
        window.history.replaceState(null, '', '#' + target);
      } catch (e) {}
    }
  };

  function activateFromHash() {
    var hash = (window.location.hash || '').replace(/^#/, '').trim();
    if (!hash) return;
    var cleanTarget = hash.replace(/^panel-/, '');
    if (document.getElementById('panel-' + cleanTarget)) {
      window.switchGuideTab(cleanTarget);
    }
  }

  document.addEventListener('DOMContentLoaded', activateFromHash);
  window.addEventListener('hashchange', activateFromHash);
})();
