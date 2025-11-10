<?php
// Footer commun — respect de la charte graphique et du thème
// Utilise getAssetsPath(), getAuthPath() et is_admin() si disponibles

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

require_once __DIR__ . '/auth.php';

?>
<link rel="stylesheet" href="<?= getAssetsPath() ?>css/footer.css">
<footer class="site-footer">
  <div class="footer-container container">
    <div class="footer-bottom">
      <small>© <?= date('Y'); ?> NextLevel. Tous droits réservés.</small>
    </div>

    <!-- Grille de liens (2 colonnes x 2 lignes) avec séparateur fin -->
    <div class="footer-links" aria-label="Liens de pied de page">
      <div class="links-grid">
        <div class="links-col">
          <a href="<?= getAuthPath() ?>index.php">Accueil</a>
          <a href="<?= getAuthPath() ?>jeux/jeux.php">Jeux</a>
        </div>
        <span class="links-separator" aria-hidden="true"></span>
        <div class="links-col">
          <a href="<?= getAuthPath() ?>actu/actu.php">Actu Gaming</a>
          <a href="<?= getAuthPath() ?>astuces/astuces.php">Astuces</a>
        </div>
      </div>
    </div>
  </div>
</footer>