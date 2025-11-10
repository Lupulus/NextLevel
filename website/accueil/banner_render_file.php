<?php
// Lire la configuration de bannière depuis website/config/banner.json
$configFile = __DIR__ . '/../config/banner.json';
$data = file_exists($configFile) ? json_decode(file_get_contents($configFile), true) : null;

if ($data && !empty($data['image_url'])):
  // valeurs par défaut sûres
  $posX = isset($data['pos_x']) ? (int)$data['pos_x'] : 50;
  $posY = isset($data['pos_y']) ? (int)$data['pos_y'] : 50;
  $zoom = isset($data['zoom'])  ? (int)$data['zoom']  : 100;
?>
<section class="banner">
  <div class="banner-viewport">
    <img
      src="<?= htmlspecialchars($data['image_url']); ?>"
      alt="<?= htmlspecialchars($data['alt_text'] ?? 'Bannière NextLevel'); ?>"
      class="banner__img"
      style="--pos-x: <?= $posX ?>%; --pos-y: <?= $posY ?>%; --zoom: <?= $zoom ?>%;">
  </div>
</section>
<?php endif; ?>
