// administration/game_approval.js — Carrousel "Approbation Jeu" + Modal de gestion

document.addEventListener('DOMContentLoaded', () => {
  const carousel = document.getElementById('gameApprovalCarousel');
  const track = document.getElementById('gameApprovalTrack');
  const progressBar = document.getElementById('gameApprovalProgress');
  const left = carousel ? carousel.querySelector('.game-arrow.left') : null;
  const right = carousel ? carousel.querySelector('.game-arrow.right') : null;

  const cards = track ? Array.from(track.querySelectorAll('.game-card')) : [];
  let index = 0;

  const updateProgress = () => {
    if (!progressBar || cards.length === 0) return;
    const visibleCount = Math.max(1, Math.floor(carousel.offsetWidth / cards[0].offsetWidth));
    const maxIndex = Math.max(0, cards.length - visibleCount);
    const pct = maxIndex === 0 ? 100 : Math.min(100, Math.round((index / maxIndex) * 100));
    progressBar.style.width = pct + '%';
  };

  const updateTransform = () => {
    if (!track || cards.length === 0) return;
    const cardWidth = cards[0].offsetWidth + 12; // 12px gap
    const x = -(index * cardWidth);
    track.style.transform = `translate3d(${x}px, 0, 0)`;
    updateProgress();
  };

  const clampIndex = (i) => {
    if (cards.length === 0) return 0;
    const visibleCount = Math.max(1, Math.floor(carousel.offsetWidth / cards[0].offsetWidth));
    const maxIndex = Math.max(0, cards.length - visibleCount);
    return Math.max(0, Math.min(i, maxIndex));
  };

  const stepLeft = () => { index = clampIndex(index - 1); updateTransform(); };
  const stepRight = () => { index = clampIndex(index + 1); updateTransform(); };

  if (left) left.addEventListener('click', stepLeft);
  if (right) right.addEventListener('click', stepRight);
  window.addEventListener('resize', updateTransform);

  // Par défaut: le plus récent est à gauche (index 0), donc rien à faire
  updateTransform();

  // ========= Modal =========
  const overlay = document.getElementById('gameModalOverlay');
  const modal = document.getElementById('gameModal');
  const closeBtn = document.getElementById('closeGameModal');
  const modalForm = document.getElementById('gameModalForm');
  const approveBtn = modalForm ? modalForm.querySelector('button[name="game_action"][value="approve"]') : null;

  const field = (id) => document.getElementById(id);
  const fId           = field('modal_game_id');
  const fTitre        = field('modal_titre');
  const fDateSortie   = field('modal_date_sortie');
  const fImageUrl     = field('modal_image_url');
  const fNoteMoyenne  = field('modal_note_moyenne');
  const fCategorie    = field('modal_categorie');
  const fDescription  = field('modal_description');
  const fPlateformes  = field('modal_plateformes');
  const fDeveloppeur  = field('modal_developpeur');
  const fEditeur      = field('modal_editeur');

  const openModal = () => {
    if (overlay) overlay.style.display = 'block';
    if (modal) modal.style.display = 'block';
  };
  const closeModal = () => {
    if (overlay) overlay.style.display = 'none';
    if (modal) modal.style.display = 'none';
  };
  if (closeBtn) closeBtn.addEventListener('click', closeModal);
  if (overlay) overlay.addEventListener('click', closeModal);

  // Remplissage des champs à partir de la carte
  cards.forEach(card => {
    card.addEventListener('click', () => {
      const get = (k) => card.getAttribute(`data-${k}`) || '';
      if (fId)          fId.value = get('id');
      if (fTitre)       fTitre.value = get('titre');
      if (fDateSortie)  fDateSortie.value = get('date_sortie');
      if (fImageUrl)    fImageUrl.value = get('image_url');
      if (fNoteMoyenne) fNoteMoyenne.value = get('note_moyenne');
      if (fCategorie)   fCategorie.value = get('categorie');
      if (fDescription) fDescription.value = get('description');
      if (fPlateformes) fPlateformes.value = get('plateformes');
      if (fDeveloppeur) fDeveloppeur.value = get('developpeur');
      if (fEditeur)     fEditeur.value = get('editeur');

      // Activer visuellement le bouton "Approuver" si déjà approuvé
      const statut = get('statut');
      if (approveBtn) {
        const isApproved = statut === 'approved';
        approveBtn.classList.toggle('btn--primary', isApproved);
        approveBtn.classList.toggle('is-active', isApproved);
      }
      openModal();
    });
    // Accessibilité: ENTER/SPACE ouvre la modal
    card.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        card.click();
      }
    });
  });
});
