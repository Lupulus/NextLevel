<?php
// index.php
session_start();

// Onglet actif via ?tab=accueil|classifier|categories|apropos|contact
$tab = $_GET['tab'] ?? 'accueil';
$tabs = [
  'accueil'    => 'Accueil',
  'apropos'    => 'À propos',
  'contact'    => 'Contact'
];
function isActive($key, $current){ return $key === $current ? 'is-active' : ''; }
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
    <div class="nav__inner container">
      <a class="brand" href="?tab=accueil" aria-label="Retour à l'accueil">
        <span class="brand__logo">⬡</span> <span class="brand__name">NextLevel</span>
      </a>

      <nav class="tabs" aria-label="Navigation principale">
        <?php foreach ($tabs as $key => $label): ?>
          <a class="tab <?php echo isActive($key, $tab); ?>" href="?tab=<?php echo $key; ?>">
            <?php echo htmlspecialchars($label, ENT_QUOTES); ?>
          </a>
        <?php endforeach; ?>
      </nav>

      <div class="nav__cta">
        <!-- Lien placeholder : crée login.php plus tard si besoin -->
        <a class="btn btn--primary" href="authentification/login.php">Connexion / Inscription</a>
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
