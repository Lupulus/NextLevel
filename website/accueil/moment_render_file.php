<?php
// moment_render_file.php
// Pour l'instant contenu statique : 10 cadres avec placeholders
$moments = [
  ['img' => 'assets/moment1.png'],
  ['img' => 'assets/moment1.png'],
  ['img' => 'assets/moment1.png'],
  ['img' => 'assets/moment1.png'],
  ['img' => 'assets/moment1.png'],
  ['img' => 'assets/moment1.png'],
  ['img' => 'assets/moment1.png'],
  ['img' => 'assets/moment1.png'],
  ['img' => 'assets/moment1.png'],
  ['img' => 'assets/moment1.png'],
];
?>
<section class="moment-grid">
  <?php foreach ($moments as $moment): ?>
    <div class="moment-card" style="background-image: url('<?= htmlspecialchars($moment['img']); ?>');">
      <!-- future grille interne par carte -->
    </div>
  <?php endforeach; ?>
</section>
