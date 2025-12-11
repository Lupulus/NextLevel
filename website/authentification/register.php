<?php
session_start();

// Récupération des erreurs si elles existent
$errors = $_SESSION['register_errors'] ?? [];
$old    = $_SESSION['register_old'] ?? [];

// Ne pas répéter les messages
unset($_SESSION['register_errors'], $_SESSION['register_old']);

// Récupérer la configuration reCAPTCHA
$config = require __DIR__ . '/../config/email.php';
$recaptchaSiteKey = $config['recaptcha']['site_key'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Inscription — NextLevel</title>
  <link rel="stylesheet" href="../css/styles-authentification.css" />
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body>
  <!-- Navbar -->
  <?php include __DIR__ . '/../includes/navbar.php'; ?>

  <!-- Formulaire -->
  <main class="container content">
    <h1 class="enregistrement">Créer un compte</h1>

    <!-- Alertes centrées au-dessus du formulaire -->
    <?php if (!empty($errors)): ?>
      <div class="alert-container">
        <div class="alert error">
          <?php foreach ($errors as $err): ?>
            <p><?php echo htmlspecialchars($err); ?></p>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

    <form class="auth-form auth-form--register" method="post" action="../bdd/register_action.php">
      <div class="form-grid">
        <!-- Colonne gauche -->
        <div class="col">
          <label for="email">Adresse e-mail</label>
          <input type="email" id="email" name="email"
                 value="<?php echo htmlspecialchars($old['email'] ?? ''); ?>"
                 placeholder="exemple@mail.com" required />

          <label for="firstname">Prénom</label>
          <input type="text" id="firstname" name="firstname"
                 value="<?php echo htmlspecialchars($old['firstname'] ?? ''); ?>"
                 placeholder="Charlie" required />

          <label for="name">Nom</label>
          <input type="text" id="name" name="name"
                 value="<?php echo htmlspecialchars($old['name'] ?? ''); ?>"
                 placeholder="Chaplin" required />
        </div>

        <!-- Colonne droite -->
        <div class="col">
          <label for="pseudo">Pseudo</label>
          <input type="text" id="pseudo" name="pseudo"
                 value="<?php echo htmlspecialchars($old['pseudo'] ?? ''); ?>"
                 placeholder="Chouchou" required />

          <label for="password">Mot de passe</label>
          <input type="password" id="password" name="password" placeholder="••••••••" required />

          <label for="confirm">Confirmer le mot de passe</label>
          <input type="password" id="confirm" name="confirm" placeholder="••••••••" required />
        </div>

        <!-- reCAPTCHA (prend toute la largeur) -->
        <div class="recaptcha">
          <div class="g-recaptcha" data-sitekey="<?= htmlspecialchars($recaptchaSiteKey) ?>" style="margin: 20px 0;"></div>
        </div>
      </div>

      <div class="form-actions">
        <button class="btn btn--primary" type="submit">S'inscrire</button>
      </div>
    </form>

    <p class="muted">Déjà un compte ? <a href="login.php">Connectez-vous</a></p>
  </main>
</body>
</html>
