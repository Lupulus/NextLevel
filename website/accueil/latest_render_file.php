<?php
// accueil/latest_render_file.php
// Affiche un carrousel des dernières sorties (jeux triés par date_sortie desc)

require_once __DIR__ . '/../bdd/bdd.php';

$latest = [];
try {
  // Priorité aux jeux approuvés avec date de sortie définie
  $stmt = $pdo->query("SELECT id, titre, image_url, date_sortie FROM jeux WHERE date_sortie IS NOT NULL AND statut='approved' ORDER BY date_sortie DESC LIMIT 10");
  $latest = $stmt->fetchAll(PDO::FETCH_ASSOC);

  // Fallback: s'il n'y en a pas, prendre les plus récents par création
  if (empty($latest)) {
    $stmt = $pdo->query("SELECT id, titre, image_url, date_sortie FROM jeux WHERE statut='approved' ORDER BY created_at DESC LIMIT 10");
    $latest = $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
} catch (PDOException $e) {
  error_log('latest_render_file: ' . $e->getMessage());
}

// Compléter jusqu'à 10 éléments si nécessaire (placeholders)
while (count($latest) < 10) {
  $latest[] = [ 'id' => 0, 'titre' => 'Bientôt disponible', 'image_url' => 'assets/default-actu.png', 'date_sortie' => null ];
}
?>
<section class="latest-section" aria-label="Dernières sorties">
  <div class="latest-carousel" id="latestCarousel" tabindex="0">
    <button class="latest-arrow left" aria-label="Jeu précédent" type="button">‹</button>

    <div class="latest-track">
      <?php foreach ($latest as $game): ?>
        <article class="latest-card" aria-label="<?= htmlspecialchars($game['titre'] ?? 'Jeu') ?>" data-game-id="<?= (int)($game['id'] ?? 0) ?>">
          <img src="<?= htmlspecialchars(($game['image_url'] ?? '') ?: 'assets/default-actu.png') ?>"
               alt="Miniature du jeu"
               class="latest-image">
        </article>
      <?php endforeach; ?>
    </div>

    <button class="latest-arrow right" aria-label="Jeu suivant" type="button">›</button>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const carousel = document.getElementById('latestCarousel');
  if (!carousel) return;

  const track = carousel.querySelector('.latest-track');
  const cards = Array.from(track.querySelectorAll('.latest-card'));
  const prevBtn = carousel.querySelector('.latest-arrow.left');
  const nextBtn = carousel.querySelector('.latest-arrow.right');
  let current = 0;

  function getGap() {
    const s = getComputedStyle(track);
    const gap = parseFloat(s.gap || s.columnGap || '0');
    return isNaN(gap) ? 0 : gap;
  }

  function getCardsPerView() {
    const pv = parseInt(getComputedStyle(carousel).getPropertyValue('--cards-per-view'), 10);
    if (!pv || pv < 1) {
      const w = carousel.getBoundingClientRect().width;
      if (w < 560) return 2;
      if (w < 960) return 3;
      return 5;
    }
    return pv;
  }

  function update() {
    const card = cards[0];
    if (!card) return;
    const cardWidth = card.getBoundingClientRect().width;
    const gap = getGap();
    const step = cardWidth + gap;
    track.style.transform = `translateX(${-current * step}px)`;
  }

  function clampIndex(i) {
    const perView = getCardsPerView();
    const maxIndex = Math.max(0, cards.length - perView);
    return Math.max(0, Math.min(i, maxIndex));
  }

  function goTo(i) {
    current = clampIndex(i);
    update();
  }

  prevBtn.addEventListener('click', () => goTo(current - 1));
  nextBtn.addEventListener('click', () => goTo(current + 1));

  carousel.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowLeft') goTo(current - 1);
    if (e.key === 'ArrowRight') goTo(current + 1);
  });

  window.addEventListener('resize', update);
  update();
});
</script>

