<?php
require_once __DIR__ . '/../bdd/bdd.php';

$configPath = __DIR__ . '/../config/top10.json';
$selectedIds = [];
if (file_exists($configPath)) {
  $data = json_decode(file_get_contents($configPath), true);
  $selectedIds = array_map('intval', $data['game_ids'] ?? []);
}

// Limiter aux 5 premiers
$selectedIds = array_slice($selectedIds, 0, 5);

$top5 = [];
if (!empty($selectedIds)) {
  $placeholders = implode(',', array_fill(0, count($selectedIds), '?'));
  $stmt = $pdo->prepare("SELECT id, titre, image_url FROM jeux WHERE id IN ($placeholders)");
  $stmt->execute($selectedIds);
  $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
  $byId = [];
  foreach ($rows as $r) { $byId[(int)$r['id']] = $r; }
  foreach ($selectedIds as $id) {
    if (isset($byId[$id])) $top5[] = $byId[$id];
  }
}

while (count($top5) < 5) {
  $top5[] = [ 'id' => 0, 'titre' => 'Bientôt disponible', 'image_url' => '../assets/default-actu.png' ];
}
?>
<section class="top5-section" aria-label="Top 5 de la semaine">
  <div class="top5-carousel" id="top5Carousel" tabindex="0">

    <div class="top5-track">
      <?php foreach ($top5 as $index => $game): ?>
        <article class="top5-card" aria-label="<?= htmlspecialchars($game['titre'] ?? ('Jeu #' . ($index+1))) ?>" data-game-id="<?= (int)($game['id'] ?? 0) ?>">
          <img src="<?= htmlspecialchars(($game['image_url'] ?? '') ?: '../assets/default-actu.png') ?>"
               alt="Miniature du jeu"
               class="top5-image top5-img">
          <span class="rank-badge" aria-hidden="false" aria-label="Rang <?= $index + 1 ?>"><?= $index + 1 ?></span>
        </article>
      <?php endforeach; ?>
    </div>

  </div>
</section>
