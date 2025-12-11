// administration/admin_shortcuts.js — Menu de raccourcis + bouton haut de page

document.addEventListener('DOMContentLoaded', () => {
  const toggle = document.getElementById('shortcutToggle');
  const panel = document.getElementById('shortcutPanel');
  const links = panel ? Array.from(panel.querySelectorAll('a.shortcut-link')) : [];
  const scrollTopBtn = document.getElementById('scrollTopBtn');

  // Toggle panel
  if (toggle && panel) {
    toggle.addEventListener('click', () => {
      panel.classList.toggle('is-open');
    });

    // Fermer si clic en dehors
    document.addEventListener('click', (e) => {
      if (!panel.classList.contains('is-open')) return;
      const isInside = panel.contains(e.target) || toggle.contains(e.target);
      if (!isInside) panel.classList.remove('is-open');
    });
  }

  // Scroll fluide vers sections
  links.forEach((a) => {
    a.addEventListener('click', (e) => {
      const href = a.getAttribute('href') || '';
      if (href.startsWith('#')) {
        e.preventDefault();
        const target = document.querySelector(href);
        if (target) {
          target.scrollIntoView({ behavior: 'smooth', block: 'start' });
          panel.classList.remove('is-open');
        }
      }
    });
  });

  // Bouton haut de page: visible après léger scroll
  const updateScrollTopVisibility = () => {
    if (!scrollTopBtn) return;
    const y = window.scrollY || document.documentElement.scrollTop || 0;
    scrollTopBtn.classList.toggle('is-visible', y > 200);
  };

  if (scrollTopBtn) {
    updateScrollTopVisibility();
    window.addEventListener('scroll', updateScrollTopVisibility, { passive: true });
    scrollTopBtn.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }
});

