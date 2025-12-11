// js/filters_tips_ajax.js — Filtres Astuces avec chargement AJAX et recherche dynamique
(function() {
  const section = document.querySelector('.filters-bar');
  const tipsGrid = document.querySelector('.tips-grid');
  if (!section || !tipsGrid) return;

  function getGrid() { return document.querySelector('.tips-grid'); }

  function pushUrl(search) {
    const base = window.location.pathname; // /astuces/astuces.php
    const params = (search instanceof URLSearchParams) ? search : new URLSearchParams(search);
    const next = `${base}?${params.toString()}`;
    history.pushState({ search: params.toString() }, '', next);
  }

  async function loadTipsWithSearch(search) {
    const params = new URLSearchParams(search);
    const endpoint = 'tips_list_render.php'; // relatif à /astuces/
    const url = `${endpoint}?${params.toString()}`;
    const grid = getGrid();
    if (!grid) return;

    grid.style.opacity = '0.6';
    try {
      const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
      const html = await res.text();
      const tmp = document.createElement('div');
      tmp.innerHTML = html.trim();
      const newGrid = tmp.querySelector('.tips-grid');
      if (!newGrid) throw new Error('Fragment inattendu: .tips-grid manquant');
      grid.replaceWith(newGrid);
    } catch (e) {
      console.error('Chargement AJAX des astuces échoué:', e);
    } finally {
      const g = getGrid(); if (g) g.style.opacity = '1';
    }
  }

  const form = document.querySelector('.filters-form');
  if (form) {
    form.addEventListener('submit', function(e) {
      e.preventDefault();
      const params = new URLSearchParams(window.location.search);
      const q = form.querySelector('input[name="q"]').value.trim();
      if (q) {
        params.set('q', q);
        params.set('cat', 'all');
      } else {
        params.delete('q');
      }
      pushUrl(params);
      loadTipsWithSearch(params);
    });

    // Recherche dynamique sur saisie (debounced)
    const input = form.querySelector('input[name="q"]');
    if (input) {
      let debounceId = null;
      input.addEventListener('input', function() {
        if (debounceId) clearTimeout(debounceId);
        debounceId = setTimeout(() => {
          const params = new URLSearchParams(window.location.search);
          const q = input.value.trim();
          if (q) {
            params.set('q', q);
            params.set('cat', 'all');
          } else {
            params.delete('q');
          }
          pushUrl(params);
          loadTipsWithSearch(params);
        }, 300);
      });
    }
  }

  // Intercepts category, sort, and reset
  document.querySelectorAll('.filters-bar .cat-chip, .filters-bar .sort-chip, .filters-bar .reset-link').forEach(a => {
    a.addEventListener('click', function(e) {
      e.preventDefault();
      const url = new URL(a.href, window.location.href);
      const clicked = url.searchParams;
      const params = new URLSearchParams(window.location.search);

      if (a.classList.contains('reset-link')) {
        params.set('cat', 'all');
        params.delete('q');
        params.set('order', 'recent');
        params.set('dir', 'desc');
      } else {
        clicked.forEach((value, key) => { params.set(key, value); });
      }

      pushUrl(params);
      loadTipsWithSearch(params);
    });
  });

  window.addEventListener('popstate', function(ev) {
    const searchStr = (ev.state && typeof ev.state.search === 'string') ? ev.state.search : window.location.search;
    loadTipsWithSearch(searchStr);
  });

  // Valeurs par défaut
  (function initDefaults(){
    const init = new URLSearchParams(window.location.search);
    let changed = false;
    if (!init.has('cat')) { init.set('cat', 'all'); changed = true; }
    if (!init.has('order')) { init.set('order', 'recent'); changed = true; }
    if (!init.has('dir')) { init.set('dir', 'desc'); changed = true; }
    if (changed) {
      const base = window.location.pathname;
      const next = `${base}?${init.toString()}`;
      history.replaceState({ search: init.toString() }, '', next);
    }
  })();
})();
