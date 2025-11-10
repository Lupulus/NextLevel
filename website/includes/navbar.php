<?php
// Navbar commune avec bouton de thème et détection de l’onglet actif
// Utilise getAssetsPath(), getAuthPath(), getUserNavigation() depuis user_nav.php

if (!function_exists('activeClass')) {
    function activeClass(bool $isActive): string
    {
        return $isActive ? ' is-active' : '';
    }
}

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/user_nav.php';

$requestUri = $_SERVER['REQUEST_URI'] ?? '';
$basename   = basename($requestUri) ?: '';

$isAccueil  = strpos($requestUri, '/index.php') !== false || $basename === '';
$isJeux     = strpos($requestUri, '/jeux/') !== false || $basename === 'jeux.php';
$isActu     = strpos($requestUri, '/actu/') !== false || $basename === 'actu.php';
$isAstuces  = strpos($requestUri, '/astuces/') !== false || $basename === 'astuces.php';
$isAdmin    = strpos($requestUri, '/administration/') !== false || $basename === 'administration.php';

?>
<link rel="stylesheet" href="<?= getAssetsPath() ?>css/navbar.css">
<header class="nav">
  <div class="nav_global container" style="display:flex; align-items:center; justify-content:space-between; gap:12px;">
    <a class="brand" href="<?= getAuthPath() ?>index.php" aria-label="Retour à l'accueil">
      <img src="<?= getAssetsPath() ?>assets/logo1.png" alt="NextLevel Logo" class="brand__img">
    </a>

    <nav class="nav_tabs" aria-label="Navigation principale" style="flex:1; display:flex; align-items:center; gap:8px;">
      <a class="btn btn--tab<?= activeClass($isAccueil); ?>" href="<?= getAuthPath() ?>index.php">ACCUEIL</a>
      <a class="btn btn--tab<?= activeClass($isJeux); ?>" href="<?= getAuthPath() ?>jeux/jeux.php">JEUX</a>
      <a class="btn btn--tab<?= activeClass($isActu); ?>" href="<?= getAuthPath() ?>actu/actu.php">ACTU GAMING</a>
      <a class="btn btn--tab<?= activeClass($isAstuces); ?>" href="<?= getAuthPath() ?>astuces/astuces.php">ASTUCES</a>
      <?php if (is_admin()): ?>
        <a class="btn btn--tab<?= activeClass($isAdmin); ?>" href="<?= getAuthPath() ?>administration/administration.php">ADMINISTRATION</a>
      <?php endif; ?>
    </nav>

    <div style="display:flex; align-items:center; gap:8px;">
      <?= getUserNavigation() ?>
      <button class="btn btn--primary" id="themeToggle" aria-label="Basculer le thème" type="button"
              data-moon="<?= getAssetsPath() ?>assets/icon-moon.svg"
              data-sun="<?= getAssetsPath() ?>assets/icon-sun.svg">
        <img src="<?= getAssetsPath() ?>assets/icon-moon.svg" alt="" class="icon-profile" style="margin-right:0;">
      </button>
    </div>
  </div>
</header>

<script>
// Gestion du thème clair/sombre (stockage en localStorage)
(function () {
  var btn = document.getElementById('themeToggle');
  if (!btn) return;
  var root = document.documentElement;
  var saved = null;
  try { saved = localStorage.getItem('theme'); } catch (e) {}
  if (saved === 'dark') { root.setAttribute('data-theme', 'dark'); }

  function updateIcon() {
    var img = btn.querySelector('img');
    if (!img) return;
    var isDark = root.getAttribute('data-theme') === 'dark';
    var sun = btn.getAttribute('data-sun');
    var moon = btn.getAttribute('data-moon');
    img.src = isDark ? sun : moon;
  }
  updateIcon();

  btn.addEventListener('click', function () {
    var isDark = root.getAttribute('data-theme') === 'dark';
    if (isDark) {
      root.removeAttribute('data-theme');
      try { localStorage.setItem('theme', 'light'); } catch (e) {}
    } else {
      root.setAttribute('data-theme', 'dark');
      try { localStorage.setItem('theme', 'dark'); } catch (e) {}
    }
    updateIcon();
  });
})();
</script>