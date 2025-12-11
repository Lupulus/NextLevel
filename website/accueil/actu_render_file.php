<?php
// accueil/actu_render_file.php
// Lit website/config/actu.json pour afficher jusqu’à 3 actualités avec image,
// cadrage (pos_x, pos_y) et zoom (%), titre et descriptif.

$configPath = __DIR__ . '/../config/actu.json';
$actus = [];
if (file_exists($configPath)) {
  $data = json_decode(file_get_contents($configPath), true);
  $actus = $data['actus'] ?? [];
}

// Fallback si aucune actu définie
if (empty($actus)) {
  $actus = [
    [ 'title' => 'Nouvelle mise à jour majeure', 'excerpt' => 'Découvrez les dernières fonctionnalités.', 'image_url' => 'assets/default-actu.png', 'pos_x' => 50, 'pos_y' => 50, 'zoom' => 100 ],
    [ 'title' => 'Tournoi communautaire ce week-end', 'excerpt' => 'Inscrivez-vous et affrontez les meilleurs.', 'image_url' => 'assets/default-actu.png', 'pos_x' => 50, 'pos_y' => 50, 'zoom' => 100 ],
  ];
}
?>
<div class="actu-carousel" id="actuCarousel" aria-label="Carrousel des actualités" tabindex="0">
  <button class="actu-arrow left" aria-label="Actualité précédente" type="button">‹</button>

  <div class="actu-track">
    <?php foreach ($actus as $index => $actu):
      $img = htmlspecialchars(($actu['image_url'] ?? '') ?: 'assets/default-actu.png');
      $posX = (int)($actu['pos_x'] ?? 50);
      $posY = (int)($actu['pos_y'] ?? 50);
      $zoom = max(50, min(300, (int)($actu['zoom'] ?? 100)));
      $scale = $zoom / 100.0;
    ?>
      <article class="actu-slide<?= $index === 0 ? ' is-active' : '' ?>">
        <img src="<?= $img ?>" alt="Illustration actualité" class="actu-image"
             style="object-position: <?= $posX ?>% <?= $posY ?>%; transform: scale(<?= $scale ?>); transform-origin: <?= $posX ?>% <?= $posY ?>%;">
        <div class="actu-overlay">
          <h3 class="actu-title"><?= htmlspecialchars($actu['title'] ?? '') ?></h3>
          <p class="actu-excerpt"><?= htmlspecialchars($actu['excerpt'] ?? '') ?></p>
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
