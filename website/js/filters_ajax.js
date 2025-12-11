// js/filters_ajax.js — Interception des filtres pour chargement AJAX de la grille
(function() {
  const section = document.querySelector('.games-section');
  if (!section) return;

  function getGrid() {
    return document.querySelector('.games-section .games-grid');
  }

  function updateCount() {
    const headerTitle = document.querySelector('.games-section .section-header .section-title');
    const cards = document.querySelectorAll('.games-section .games-grid .game-card');
    if (headerTitle) headerTitle.textContent = `Résultats (${cards.length})`;
  }

  function rebindCardHover() {
    document.querySelectorAll('.game-card, .top-game-card').forEach(card => {
      card.addEventListener('mouseenter', function() {
        this.style.transform = this.classList.contains('top-game-card') ? 'translateY(-8px)' : 'scale(1.05)';
      });
      card.addEventListener('mouseleave', function() {
        this.style.transform = this.classList.contains('top-game-card') ? 'translateY(0)' : 'scale(1)';
      });
    });
  }

  function setActiveChipsFromParams(params) {
    const cat = params.get('cat') || 'all';
    // Par défaut: tri "Récents" (created_at desc)
    const order = params.get('order') || 'recent';
    const dir = params.get('dir') || 'desc';

    document.querySelectorAll('.filters-bar .cat-chip').forEach(a => {
      a.classList.remove('is-active');
      const url = new URL(a.href, window.location.href);
      const aCat = url.searchParams.get('cat') || 'all';
      if (aCat.toLowerCase() === cat.toLowerCase()) a.classList.add('is-active');
    });

    document.querySelectorAll('.filters-bar .sort-chip').forEach(a => {
      a.classList.remove('is-active');
      const url = new URL(a.href, window.location.href);
      const aOrder = url.searchParams.get('order') || '';
      const aDir = url.searchParams.get('dir') || '';
      if (aOrder === order && aDir === dir) a.classList.add('is-active');
    });
  }

  async function loadGamesWithSearch(search) {
    const params = new URLSearchParams(search);
    // Met à jour l'état visuel des chips en amont
    setActiveChipsFromParams(params);

    const endpoint = 'games_list_render.php'; // relatif à /jeux/
    const url = `${endpoint}?${params.toString()}`;
    const grid = getGrid();
    if (!grid) return;

    // Optionnel: état de chargement simple
    grid.style.opacity = '0.6';

    try {
      const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
      const html = await res.text();
      // Remplace la grille entière par le fragment retourné
      const tmp = document.createElement('div');
      tmp.innerHTML = html.trim();
      const newGrid = tmp.querySelector('.games-grid');
      if (!newGrid) throw new Error('Fragment inattendu: .games-grid manquant');
      grid.replaceWith(newGrid);
      updateCount();
      rebindCardHover();
    } catch (e) {
      console.error('Chargement AJAX des jeux échoué:', e);
    } finally {
      const g = getGrid();
      if (g) g.style.opacity = '1';
    }
  }

  function pushUrl(search) {
    const base = window.location.pathname; // /jeux/jeux.php
    const params = (search instanceof URLSearchParams) ? search : new URLSearchParams(search);
    const next = `${base}?${params.toString()}`;
    // Stocke une chaîne clonable plutôt que l'objet URLSearchParams
    history.pushState({ search: params.toString() }, '', next);
  }

  // Intercepte le submit du formulaire
  const form = document.querySelector('.filters-form');
  if (form) {
    form.addEventListener('submit', function(e) {
      e.preventDefault();
      const params = new URLSearchParams(window.location.search);
      const q = form.querySelector('input[name="q"]').value.trim();
      if (q) {
        params.set('q', q);
        // La recherche doit s'appliquer sur tous les jeux
        params.set('cat', 'all');
      } else {
        params.delete('q');
      }
      pushUrl(params);
      loadGamesWithSearch(params);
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
          loadGamesWithSearch(params);
        }, 300);
      });
    }
  }

  // Intercepte les clics sur catégories, tri et reset
  document.querySelectorAll('.filters-bar .cat-chip, .filters-bar .sort-chip, .filters-bar .reset-link').forEach(a => {
    a.addEventListener('click', function(e) {
      e.preventDefault();
      const url = new URL(a.href, window.location.href);
      const clicked = url.searchParams;
      // Merge avec l'état courant pour un filtrage cumulatif (cat + order + q)
      const params = new URLSearchParams(window.location.search);

      if (a.classList.contains('reset-link')) {
        // Réinitialisation : catégorie "all" et nettoyage recherche/tri
        params.set('cat', 'all');
        params.delete('q');
        // Par défaut: "Récents"
        params.set('order', 'recent');
        params.set('dir', 'desc');
      } else {
        // Appliquer les paramètres du lien cliqué en conservant les existants
        clicked.forEach((value, key) => {
          params.set(key, value);
        });
      }

      pushUrl(params);
      loadGamesWithSearch(params);
    });
  });

  // Gère le retour navigateur
  window.addEventListener('popstate', function(ev) {
    const searchStr = (ev.state && typeof ev.state.search === 'string')
      ? ev.state.search
      : window.location.search; // ex: ?cat=all&q=foo
    loadGamesWithSearch(searchStr);
  });

  // Définition des valeurs par défaut dans l'URL si absentes (sans ajouter d'entrée d'historique)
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

  // Initialisation: met à jour les chips selon l'URL courante
  setActiveChipsFromParams(new URLSearchParams(window.location.search));
})();
