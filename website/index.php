<?php
// index.php
session_start();
require_once __DIR__ . '/includes/auth.php';

// Détection du chemin courant (ex: /actu/actu.php)
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';

// Flags d’onglet actif (selon l’URL)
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
</head>
<body>
  <!-- Top Nav -->
  <header class="nav">
    <div class="nav_global container">

      <a class="brand" href="index.php" aria-label="Retour à l'accueil">
        <!-- Ajuste le chemin du logo selon ton arborescence -->
        <img src="assets/logo1.png" alt="NextLevel Logo" class="brand__img">
      </a>

      <nav class="nav_tabs" aria-label="Navigation principale">
        <a class="btn btn--tab<?= activeClass($isAccueil); ?>" href="index.php">ACCUEIL</a>
        <a class="btn btn--tab<?= activeClass($isJeux); ?>" href="jeux/jeux.php">JEUX</a>
        <a class="btn btn--tab<?= activeClass($isActu); ?>" href="actu/actu.php">ACTU GAMING</a>
        <a class="btn btn--tab<?= activeClass($isAstuces); ?>" href="astuces/astuces.php">ASTUCES</a>
        <?php if (is_admin()): ?>
          <a class="btn btn--tab<?= activeClass(basename($path) === 'administration.php'); ?>" href="administration/administration.php">ADMINISTRATION</a>
        <?php endif; ?>
      </nav>

      <div class="nav_authentification">
        <a class="btn btn--primary" href="authentification/login.php">
          <img src="assets/icon-profile.png" alt="" class="icon-profile">
          CONNEXION
        </a>
      </div>
    </div>
  </header>

  <!-- Page content -->
  <main class="container content">
    <?php include __DIR__ . '/banner_render_file.php'; ?>

    <h1>EN CE MOMENT</h1>
    <?php include __DIR__ . '/moment_render_file.php'; ?>
    
    <h1>ACTUALITÉS</h1>
    <h1>TOP 10 DES JEUX DU MOIS</h1>
    <h1>DERNIÈRES SORTIES</h1>
  </main>

  <footer class="footer">
    <div class="container">
      <small>© <?= date('Y'); ?> NextLevel. Tous droits réservés.</small>
    </div>
  </footer>
</body>
</html>
