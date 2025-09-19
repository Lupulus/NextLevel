<?php
// login.php
session_start();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    //METTRE ICI la vérif BDD
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Connexion — NextLevel</title>
  <link rel="stylesheet" href="../css/styles-authentification.css" />
</head>
<body>
  <!-- Formulaire -->
  <header class="nav">
    <div class="nav__inner container">
      <a class="brand" href="../index.php" aria-label="Retour à l'accueil">
        <img src="../assets/logo1.png" alt="NextLevel Logo" class="brand__img">
      </a>
    </div>
  </header>
  <main class="container content">
    <h1 class="connexion">Connexion</h1>

    <?php if ($error): ?>
      <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form class="auth-form" method="post">
      <label for="email">Adresse e-mail</label>
      <input type="email" id="email" name="email" placeholder="exemple@mail.com" required />

      <label for="password">Mot de passe</label>
      <input type="password" id="password" name="password" placeholder="••••••••" required />

      <p class="forgot">
        <a href="forgot-password.php">Mot de passe oublié ?</a>
      </p>

      <button class="btn btn--primary" type="submit">Se connecter</button>
    </form>

    <p class="muted">Pas encore de compte ? <a href="register.php">Inscrivez-vous</a></p>
  </main>
</body>
</html>
