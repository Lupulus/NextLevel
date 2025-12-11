<?php
// index.php
session_start();
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/user_nav.php';

// Détection du chemin courant (ex: /actu/actu.php)
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';

// Flags d'onglet actif (selon l'URL)
$isAccueil      = $path === '/' || basename($path) === 'index.php';
$isJeux      = str_contains($path, '/jeux/');
$isActu      = str_contains($path, '/actu/');
$isAstuces = str_contains($path, '/astuces/');
$isAuth      = str_contains($path, '/authentification/');

// Petite fonction utilitaire
function activeClass(bool $isActive): string { return $isActive ? ' is-active' : ''; }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>NextLevel — Classifier jeu</title>
  <link rel="stylesheet" href="css/styles-accueil.css" />
  <link rel="stylesheet" href="css/styles-jeux.css" />
</head>
<body>
  <!-- Top Nav -->
  <?php include __DIR__ . '/includes/navbar.php'; ?>

  <!-- Page content -->
  <main class="container content">
    <?php include __DIR__ . '/accueil/banner_render_file.php'; ?>

    <h1>EN CE MOMENT</h1>
    <?php include __DIR__ . '/accueil/moment_render_file.php'; ?>
    
    <h1>ACTUALITÉS</h1>
    <div class="actu-section" aria-label="Section Actualités">
      <div class="actu-bg actu-bg--top" aria-hidden="true"></div>
      <?php include __DIR__ . '/accueil/actu_render_file.php'; ?>
      <div class="actu-bg actu-bg--bottom" aria-hidden="true"></div>
    </div>
      <h1>TOP 10 DES JEUX DU MOIS</h1>
      <?php include __DIR__ . '/accueil/top10_render_file.php'; ?>
    <h1>DERNIÈRES SORTIES</h1>
    <?php include __DIR__ . '/accueil/latest_render_file.php'; ?>
  </main>

  <?php include __DIR__ . '/includes/footer.php'; ?>

  <?php include __DIR__ . '/includes/game_modal.php'; ?>

  <script src="js/user-menu.js" defer></script>
  <script src="js/game_modal.js" defer></script>
</body>
</html>
