<?php
// administration.php

require_once __DIR__ . '/../includes/auth.php';
require_admin('../authentification/login.php'); // si pas admin → login
session_start();

// Détection du chemin courant (ex: /actu/actu.php)
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';

// Flags d’onglet actif (selon l’URL)
$isJeux      = $path === '/' || basename($path) === 'index.php';
$isActu      = str_contains($path, '/actu/');
$isBonsPlans = str_contains($path, '/bonsplans/');
$isAuth      = str_contains($path, '/authentification/');
$isAdmin     = basename($path) === 'administration.php';

// utilitaire classe active
function activeClass(bool $isActive): string { return $isActive ? ' is-active' : ''; }

// --- Gestion formulaire bannière ---
$configDir  = __DIR__ . '/../config';
$configFile = $configDir . '/banner.json';
if (!is_dir($configDir)) { mkdir($configDir, 0755, true); }

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['banner_home_url'])) {
  $url = trim($_POST['banner_home_url']);

  // booléen preview activée ?
  $previewEnabled = isset($_POST['preview_enabled']) ? true : false;

  // valeurs de cadrage
  $posX = isset($_POST['pos_x']) ? max(0, min(100, (int)$_POST['pos_x'])) : 50; // %
  $posY = isset($_POST['pos_y']) ? max(0, min(100, (int)$_POST['pos_y'])) : 50; // %
  $zoom = isset($_POST['zoom'])  ? max(100, min(300, (int)$_POST['zoom']))  : 100; // %

  $isValid = filter_var($url, FILTER_VALIDATE_URL) || preg_match('~^(\/|assets\/)~', $url);
  if ($isValid) {
    $data = [
      'page_slug'       => 'home',
      'image_url'       => $url,
      'alt_text'        => 'Bannière NextLevel',
      'preview_enabled' => $previewEnabled,
      'pos_x'           => $posX,  // 0-100 (%)
      'pos_y'           => $posY,  // 0-100 (%)
      'zoom'            => $zoom,  // 100-300 (%)
      'updated_at'      => date('c'),
    ];
    file_put_contents($configFile, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    $msg = "Bannière enregistrée ✅";
  } else {
    $msg = "URL invalide ❌ (utilise une URL absolue https://… ou un chemin relatif /assets/…)";
  }
}

$current = file_exists($configFile) ? json_decode(file_get_contents($configFile), true) : null;

// valeurs par défaut affichage
$curUrl   = $current['image_url']       ?? '';
$curPrev  = $current['preview_enabled'] ?? false;
$curPosX  = $current['pos_x']           ?? 50;
$curPosY  = $current['pos_y']           ?? 50;
$curZoom  = $current['zoom']            ?? 100;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Administration — NextLevel</title>
  <link rel="stylesheet" href="../css/styles-administration.css" />
</head>
<body>
  <!-- Top Nav -->
  <header class="nav">
    <div class="nav_global container">

      <a class="brand" href="../index.php" aria-label="Retour à l'accueil">
        <img src="../assets/logo1.png" alt="NextLevel Logo" class="brand__img">
      </a>

      <nav class="nav_tabs" aria-label="Navigation principale">
        <a class="btn btn--tab<?= activeClass($isJeux); ?>" href="../index.php">JEUX</a>
        <a class="btn btn--tab<?= activeClass($isActu); ?>" href="../actu/actu.php">ACTU GAMING</a>
        <a class="btn btn--tab<?= activeClass($isBonsPlans); ?>" href="../bonsplans/bonsplans.php">BONS PLANS</a>
        <a class="btn btn--tab<?= activeClass($isAdmin); ?>" href="../administration/administration.php">ADMINISTRATION</a>
      </nav>

      <div class="nav_authentification">
        <a class="btn btn--primary" href="../authentification/login.php">
          <img src="../assets/icon-profile.png" alt="" class="icon-profile">
          CONNEXION
        </a>
      </div>
    </div>
  </header>

  <!-- Contenu -->
  <main class="container content">
    <h1>Administration</h1>

    <?php if ($msg): ?>
      <div class="alert <?= str_starts_with($msg, 'Bannière') ? 'ok' : 'error' ?>"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

  <section class="card banner-admin">
    <h2>Bannière d’accueil</h2>
    <p>Définis l’image de bannière affichée sur la page d’accueil.</p>

    <form method="post" class="banner-form" id="bannerForm">
      <label for="banner_home_url">Lien de l’image (URL ou chemin relatif)</label>
      <input type="text" id="banner_home_url" name="banner_home_url"
            placeholder="https://cdn.exemple.com/hero.jpg ou /assets/hero.jpg"
            value="<?= htmlspecialchars($curUrl) ?>" required>

      <div class="preview-toggle">
        <label class="chk">
          <input type="checkbox" name="preview_enabled" id="preview_enabled" <?= $curPrev ? 'checked' : '' ?>>
          Activer la prévisualisation (optionnel)
        </label>
      </div>

      <div class="crop-controls" id="cropControls" style="display: <?= $curPrev ? 'grid' : 'none' ?>;">
        <div class="grid2">
          <label>Position X (%)<input type="range" name="pos_x" id="pos_x" min="0" max="100" value="<?= (int)$curPosX ?>"></label>
          <label>Position Y (%)<input type="range" name="pos_y" id="pos_y" min="0" max="100" value="<?= (int)$curPosY ?>"></label>
        </div>
        <label>Zoom (%)<input type="range" name="zoom" id="zoom" min="50" max="300" value="<?= (int)$curZoom ?>"></label>
      </div>

      <div class="banner-actions">
        <button type="submit" class="btn btn--primary">Changer l’image / bannière</button>
      </div>
    </form>

    <!-- Prévisualisation (même rendu que l’accueil) -->
    <div class="banner-preview" id="bannerPreview" style="display: <?= $curPrev ? 'block' : 'none' ?>;">
      <h3>Aperçu actuel</h3>
      <div class="banner-viewport">
        <img id="previewImg"
            src="<?= htmlspecialchars($curUrl ?: '') ?>"
            alt="Aperçu bannière"
            class="banner__img"
            style="--pos-x: <?= (int)$curPosX ?>%; --pos-y: <?= (int)$curPosY ?>%; --zoom: <?= (int)$curZoom ?>%;">
      </div>
    </div>
  </section>

  <script type="text/javascript" src="banner_live_preview.js"></script>

  </main>

  <footer class="footer">
    <div class="container">
      <small>© <?= date('Y'); ?> NextLevel. Tous droits réservés.</small>
    </div>
  </footer>
</body>
</html>
