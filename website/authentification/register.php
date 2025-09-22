<?php
// register.php
session_start();

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $firstname = $_POST['firstname'] ?? '';
    $name = $_POST['name'] ?? '';
    $pseudo = $_POST['pseudo'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Adresse e-mail invalide.";
    } elseif ($password !== $confirm) {
        $message = "Les mots de passe ne correspondent pas.";
    } elseif (strlen($firstname) < 3) {
        $message = "Le prénom doit contenir au moins 3 caractères.";
    } elseif (strlen($name) < 3) {
        $message = "Le nom doit contenir au moins 3 caractères.";
    } elseif (strlen($pseudo) < 4) {
        $message = "Le pseudo doit contenir au moins 3 caractères.";
    } elseif (strlen($password) < 6) {
        $message = "Le mot de passe doit contenir au moins 6 caractères.";
    } else {
        // ⚠️ Normalement ici on enregistre en BDD
        $_SESSION['user'] = $email;
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Inscription — NextLevel</title>
  <link rel="stylesheet" href="/css/styles-authentification.css" />
</head>
<body>
  <!-- Barre de navigation -->
  <header class="nav">
    <div class="nav__inner container">
      <a class="brand" href="../index.php" aria-label="Retour à l'accueil">
        <img src="../assets/logo1.png" alt="NextLevel Logo" class="brand__img">
      </a>
    </div>
  </header>

  <!-- Formulaire -->
  <main class="container content">
    <h1 class="enregistrement">Créer un compte</h1>

    <?php if ($message): ?>
      <div class="alert error"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <form class="auth-form" method="post" action="../bdd/register_action.php">
      <label for="email">Adresse e-mail</label>
      <input type="email" id="email" name="email" placeholder="exemple@mail.com" required />

      <label for="firstname">Prénom</label>
      <input type="firstname" id="firstname" name="firstname" placeholder="Charlie" required />

      <label for="name">Nom</label>
      <input type="name" id="name" name="name" placeholder="Chaplin" required />

      <label for="pseudo">Pseudo</label>
      <input type="pseudo" id="pseudo" name="pseudo" placeholder="Chouchou" required />

      <label for="password">Mot de passe</label>
      <input type="password" id="password" name="password" placeholder="••••••••" required />

      <label for="confirm">Confirmer le mot de passe</label>
      <input type="password" id="confirm" name="confirm" placeholder="••••••••" required />

      <button class="btn btn--primary" type="submit">S'inscrire</button>
    </form>

    <p class="muted">Déjà un compte ? <a href="login.php">Connectez-vous</a></p>
  </main>
</body>
</html>
