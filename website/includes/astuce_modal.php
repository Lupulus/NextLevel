<?php
// Modale réutilisable pour afficher les détails d'une astuce et ses commentaires
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/auth.php';
?>
    <link rel="stylesheet" href="<?= getAssetsPath() ?>css/styles-game-modal.css">
    <link rel="stylesheet" href="<?= getAssetsPath() ?>css/styles-astuce-modal.css">
<script>window.NL_BASE_PATH = "<?= getAuthPath() ?>";</script>
<div id="siteAstuceModalOverlay" class="game-modal-overlay" hidden></div>
<div id="siteAstuceModal" class="game-modal" hidden role="dialog" aria-modal="true" aria-labelledby="astuceModalTitle">
  <div class="game-modal__header">
    <h3 id="astuceModalTitle">Détails de l’astuce</h3>
    <button type="button" class="game-modal__close" id="astuceModalCloseBtn" aria-label="Fermer">×</button>
  </div>
  <div class="game-modal__body">
    <div class="game-modal__left" id="astuceModalLeft"></div>
    <div class="game-modal__right" id="astuceModalRight"></div>
  </div>
</div>
