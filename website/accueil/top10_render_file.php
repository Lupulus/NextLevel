<?php
// accueil/top10_render_file.php
// Lit la configuration website/config/top10.json et affiche un carrousel des
// jeux sélectionnés (max 10), avec badge de rang.

require_once __DIR__ . '/../bdd/bdd.php';

$configPath = __DIR__ . '/../config/top10.json';
$selectedIds = [];
if (file_exists($configPath)) {
  $data = json_decode(file_get_contents($configPath), true);
  $selectedIds = array_map('intval', $data['game_ids'] ?? []);
}

$top10 = [];
if (!empty($selectedIds)) {
  $placeholders = implode(',', array_fill(0, count($selectedIds), '?'));
  $stmt = $pdo->prepare("SELECT id, titre, image_url FROM jeux WHERE id IN ($placeholders)");
  $stmt->execute($selectedIds);
  $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
  $byId = [];
  foreach ($rows as $r) { $byId[(int)$r['id']] = $r; }
  foreach ($selectedIds as $id) {
    if (isset($byId[$id])) $top10[] = $byId[$id];
  }
}

// Fallback: compléter à 10 avec placeholders
while (count($top10) < 10) {
  $top10[] = [ 'id' => 0, 'titre' => 'Bientôt disponible', 'image_url' => 'assets/default-actu.png' ];
}
?>
<section class="top10-section" aria-label="Top 10 des jeux du mois">
  <div class="top10-carousel" id="top10Carousel" tabindex="0">
    <button class="top10-arrow left" aria-label="Jeu précédent" type="button">‹</button>

    <div class="top10-track">
      <?php foreach ($top10 as $index => $game): ?>
        <article class="top10-card" aria-label="<?= htmlspecialchars($game['titre'] ?? ('Jeu #' . ($index+1))) ?>" data-game-id="<?= (int)($game['id'] ?? 0) ?>">
          <img src="<?= htmlspecialchars(($game['image_url'] ?? '') ?: 'assets/default-actu.png') ?>"
               alt="Miniature du jeu"
               class="top10-image">
          <span class="rank-badge" aria-hidden="false" aria-label="Rang <?= $index + 1 ?>"><?= $index + 1 ?></span>
        </article>
      <?php endforeach; ?>
    </div>

    <button class="top10-arrow right" aria-label="Jeu suivant" type="button">›</button>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const carousel = document.getElementById('top10Carousel');
  if (!carousel) return;

  const track = carousel.querySelector('.top10-track');
  const cards = Array.from(track.querySelectorAll('.top10-card'));
  const prevBtn = carousel.querySelector('.top10-arrow.left');
  const nextBtn = carousel.querySelector('.top10-arrow.right');
  let current = 0;

  function getGap() {
    const s = getComputedStyle(track);
    const gap = parseFloat(s.gap || s.columnGap || '0');
    return isNaN(gap) ? 0 : gap;
  }

  function getCardsPerView() {
    const pv = parseInt(getComputedStyle(carousel).getPropertyValue('--cards-per-view'), 10);
    if (!pv || pv < 1) {
      // fallback selon la largeur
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

  // Navigation clavier
  carousel.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowLeft') goTo(current - 1);
    if (e.key === 'ArrowRight') goTo(current + 1);
  });

  window.addEventListener('resize', update);
  update();
});
</script>
