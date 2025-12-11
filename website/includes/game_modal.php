<?php
// Modal réutilisable pour afficher les détails d'un jeu et ses commentaires
?>
<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/auth.php';
?>
<link rel="stylesheet" href="<?= getAssetsPath() ?>css/styles-game-modal.css">
<script>window.NL_BASE_PATH = "<?= getAuthPath() ?>";</script>
<div id="siteGameModalOverlay" class="game-modal-overlay" hidden></div>
<div id="siteGameModal" class="game-modal" hidden role="dialog" aria-modal="true" aria-labelledby="gameModalTitle">
  <div class="game-modal__header">
    <h3 id="gameModalTitle">Détails du jeu</h3>
    <button type="button" class="game-modal__close" aria-label="Fermer">×</button>
  </div>
  <div class="game-modal__body">
    <div class="game-modal__left" id="gameModalLeft"></div>
    <div class="game-modal__right" id="gameModalRight"></div>
  </div>
</div>

