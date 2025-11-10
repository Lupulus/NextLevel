<?php
// accueil/actu_render_file.php
// Rendu de la section Actualités (front uniquement, prêt pour back futur)
// Prépare une liste statique d’actus; pourra être remplacée par des données BDD/APIs
$actus = [
    [
        'title' => 'Nouvelle mise à jour majeure',
        'excerpt' => 'Découvrez les dernières fonctionnalités et améliorations de gameplay.',
        'image' => 'assets/default-actu.png',
    ],
    [
        'title' => 'Tournoi communautaire ce week-end',
        'excerpt' => 'Inscrivez-vous et affrontez les meilleurs joueurs de la communauté.',
        'image' => 'assets/default-actu.png',
    ],
];
?>
<div class="actu-carousel" id="actuCarousel" aria-label="Carrousel des actualités" tabindex="0">
  <button class="actu-arrow left" aria-label="Actualité précédente" type="button">‹</button>

  <div class="actu-track">
    <?php foreach ($actus as $index => $actu): ?>
      <article class="actu-slide<?= $index === 0 ? ' is-active' : '' ?>">
        <img src="<?= htmlspecialchars($actu['image']) ?>" alt="Illustration actualité" class="actu-image">
        <div class="actu-overlay">
          <h3 class="actu-title"><?= htmlspecialchars($actu['title']) ?></h3>
          <p class="actu-excerpt"><?= htmlspecialchars($actu['excerpt']) ?></p>
        </div>
      </article>
    <?php endforeach; ?>
  </div>

  <button class="actu-arrow right" aria-label="Actualité suivante" type="button">›</button>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const carousel = document.getElementById('actuCarousel');
  if (!carousel) return;

  const track = carousel.querySelector('.actu-track');
  const slides = Array.from(track.querySelectorAll('.actu-slide'));
  const overlays = slides.map(slide => slide.querySelector('.actu-overlay'));
  const prevBtn = carousel.querySelector('.actu-arrow.left');
  const nextBtn = carousel.querySelector('.actu-arrow.right');
  let current = 0;

  function update() {
    const slideWidth = carousel.getBoundingClientRect().width;
    track.style.transform = `translateX(${-current * slideWidth}px)`;
  }

  function goTo(i) {
    // Fade-out de l’overlay courant
    if (overlays[current]) {
      overlays[current].classList.remove('is-visible');
    }

    // Calcul du prochain index et translation horizontale
    const nextIndex = (i + slides.length) % slides.length;
    current = nextIndex;
    update();

    // Une fois le slide en place, fade-in de l’overlay ciblé
    const onDone = () => {
      if (overlays[current]) {
        overlays[current].classList.add('is-visible');
      }
    };
    // Utiliser once:true pour éviter l’empilement des listeners
    track.addEventListener('transitionend', onDone, { once: true });
  }

  prevBtn.addEventListener('click', () => goTo(current - 1));
  nextBtn.addEventListener('click', () => goTo(current + 1));

  // Clic sur une "fenêtre" (slide) pour passer à la suivante
  slides.forEach(slide => {
    slide.addEventListener('click', () => goTo(current + 1));
  });

  // Navigation clavier
  carousel.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowLeft') goTo(current - 1);
    if (e.key === 'ArrowRight') goTo(current + 1);
  });

  // Ajuster la position au redimensionnement
  window.addEventListener('resize', update);
  // Init
  // Initialiser l’état de visibilité des overlays
  overlays.forEach((ov, idx) => {
    if (!ov) return;
    if (idx === 0) ov.classList.add('is-visible');
    else ov.classList.remove('is-visible');
  });
  update();
});
</script>