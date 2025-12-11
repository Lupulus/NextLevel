<?php
// moment_render_file.php
// Lit la configuration depuis website/config/moments.json (ids de jeux)
// et affiche jusqu’à 10 cartes avec l’image du jeu.

require_once __DIR__ . '/../bdd/bdd.php';

$configPath = __DIR__ . '/../config/moments.json';
$selectedIds = [];
if (file_exists($configPath)) {
  $data = json_decode(file_get_contents($configPath), true);
  $selectedIds = array_map('intval', $data['game_ids'] ?? []);
}

$games = [];
if (!empty($selectedIds)) {
  // Récupère les jeux par leurs IDs (preserve order)
  $placeholders = implode(',', array_fill(0, count($selectedIds), '?'));
  $stmt = $pdo->prepare("SELECT id, titre, image_url FROM jeux WHERE id IN ($placeholders)");
  $stmt->execute($selectedIds);
  $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
  // indexer par id pour préserver l'ordre de selectedIds
  $byId = [];
  foreach ($rows as $r) { $byId[(int)$r['id']] = $r; }
  foreach ($selectedIds as $id) {
    if (isset($byId[$id])) $games[] = $byId[$id];
  }
}

// Fallback si aucune sélection: 10 placeholders
if (empty($games)) {
  for ($i=0; $i<10; $i++) {
    $games[] = ['id' => 0, 'titre' => 'Bientôt disponible', 'image_url' => 'assets/moment1.png'];
  }
}
?>
<section class="moment-grid">
  <?php foreach ($games as $g): ?>
    <div class="moment-card" title="<?= htmlspecialchars($g['titre'] ?? '') ?>" data-game-id="<?= (int)($g['id'] ?? 0) ?>"
         style="background-image: url('<?= htmlspecialchars($g['image_url'] ?: 'assets/moment1.png'); ?>');">
    </div>
  <?php endforeach; ?>
</section>
