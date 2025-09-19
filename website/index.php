<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ✅ Vérification de session (affiche un message si connecté ou pas)
if (isset($_SESSION['user_id'])) {
    echo "<p style='background:lightgreen;padding:10px;'>✅ Connecté en tant que "
        . htmlspecialchars($_SESSION['user_nom'])
        . " (ID: " . $_SESSION['user_id'] . ")</p>";
} else {
    echo "<p style='background:lightcoral;padding:10px;'>❌ Pas connecté</p>";
}

// Onglet actif via ?tab=accueil|apropos|contact
$tab = $_GET['tab'] ?? 'accueil';
$tabs = [
  'accueil' => 'Accueil',
  'apropos' => 'À propos',
  'contact' => 'Contact'
];

function isActive($key, $current) {
    return $key === $current ? 'is-active' : '';
}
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
        <img src="../assets/logo1.png" alt="NextLevel Logo" class="brand__img">
      </a>

      <div class="nav_jeux">
        <a class="btn btn--primary" href="index.php">JEUX</a>
      </div>

      <div class="nav_actu">
        <a class="btn btn--primary" href="actu/actu.php">ACTU GAMING</a>
      </div>

      <div class="nav_bonsplans">
        <a class="btn btn--primary" href="bonsplans/bonsplans.php">BONS PLANS</a>
      </div>

      <div class="nav_authentification">
        <a class="btn btn--primary" href="authentification/login.php">CONNEXION</a>
      </div>
    </div>
  </header>

  <!-- Page content -->
  <main class="container content">
    <?php if ($tab === 'accueil'): ?>
      <h1>Bienvenue sur NextLevel</h1>
    <?php elseif ($tab === 'apropos'): ?>
      <h1>À propos</h1>
      <p>NextLevel est un outil open-source pour classifier les sites web.</p>
    <?php elseif ($tab === 'contact'): ?>
      <h1>Contact</h1>
      <p>Écrivez-nous à <a href="mailto:contact@nextlevel.dev">contact@nextlevel.dev</a>.</p>
    <?php endif; ?>
  </main>

  <footer class="footer">
    <div class="container">
      <small>© <?php echo date('Y'); ?> NextLevel. Tous droits réservés.</small>
    </div>
  </footer>
</body>
</html>
