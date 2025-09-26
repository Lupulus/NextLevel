<?php
session_start();
require_once __DIR__ . '/../bdd/bdd.php';

$message = '';
$messageType = '';
$validToken = false;
$user = null;

// Récupérer le token depuis l'URL
$token = $_GET['token'] ?? '';

if (empty($token)) {
    $message = "Token de réinitialisation manquant.";
    $messageType = 'error';
} else {
    try {
        // Vérifier la validité du token
        $stmt = $pdo->prepare("
            SELECT id, prenom, nom, email 
            FROM utilisateurs 
            WHERE password_reset_token = :token 
            AND password_reset_expires > NOW()
        ");
        $stmt->execute(['token' => $token]);
        $user = $stmt->fetch();
        
        if ($user) {
            $validToken = true;
        } else {
            $message = "Token de réinitialisation invalide ou expiré.";
            $messageType = 'error';
        }
    } catch (PDOException $e) {
        $message = "Erreur serveur. Veuillez réessayer plus tard.";
        $messageType = 'error';
        error_log("Erreur reset-password: " . $e->getMessage());
    }
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $validToken) {
    $newPassword = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    // Validation
    if (empty($newPassword)) {
        $message = "Veuillez saisir un nouveau mot de passe.";
        $messageType = 'error';
    } elseif (strlen($newPassword) < 8) {
        $message = "Le mot de passe doit contenir au moins 8 caractères.";
        $messageType = 'error';
    } elseif ($newPassword !== $confirmPassword) {
        $message = "Les mots de passe ne correspondent pas.";
        $messageType = 'error';
    } else {
        try {
            // Hacher le nouveau mot de passe
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            
            // Mettre à jour le mot de passe et supprimer le token
            $updateStmt = $pdo->prepare("
                UPDATE utilisateurs 
                SET mot_de_passe = :password,
                    password_reset_token = NULL,
                    password_reset_expires = NULL
                WHERE id = :id
            ");
            $updateStmt->execute([
                'password' => $hashedPassword,
                'id' => $user['id']
            ]);
            
            $message = "Votre mot de passe a été réinitialisé avec succès. Vous pouvez maintenant vous connecter.";
            $messageType = 'success';
            $validToken = false; // Empêcher d'afficher le formulaire
            
        } catch (PDOException $e) {
            $message = "Erreur lors de la mise à jour du mot de passe. Veuillez réessayer.";
            $messageType = 'error';
            error_log("Erreur update password: " . $e->getMessage());
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réinitialiser le mot de passe — NextLevel</title>
    <link rel="stylesheet" href="../css/styles-authentification.css">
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

    <main class="container content">
        <h1 class="connexion">Réinitialiser le mot de passe</h1>

        <!-- Alertes centrées au-dessus du formulaire -->
        <?php if ($message): ?>
            <div class="alert-container">
                <div class="alert <?= $messageType ?>">
                    <?= htmlspecialchars($message) ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($validToken && $user): ?>
            <div class="user-info">
                <p>Bonjour <strong><?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?></strong>,</p>
                <p>Veuillez saisir votre nouveau mot de passe ci-dessous.</p>
            </div>

            <form class="auth-form" method="post">
                <label for="password">Nouveau mot de passe</label>
                <input type="password" id="password" name="password" 
                       placeholder="Minimum 8 caractères" required 
                       minlength="8" />

                <label for="confirm_password">Confirmer le mot de passe</label>
                <input type="password" id="confirm_password" name="confirm_password" 
                       placeholder="Répétez le mot de passe" required 
                       minlength="8" />

                <button class="btn btn--primary" type="submit">Réinitialiser le mot de passe</button>
            </form>

            <script>
                // Validation côté client pour la confirmation du mot de passe
                document.getElementById('confirm_password').addEventListener('input', function() {
                    const password = document.getElementById('password').value;
                    const confirmPassword = this.value;
                    
                    if (password !== confirmPassword) {
                        this.setCustomValidity('Les mots de passe ne correspondent pas');
                    } else {
                        this.setCustomValidity('');
                    }
                });
            </script>

        <?php elseif ($messageType === 'success'): ?>
            <p class="muted" style="text-align: center; margin-top: 20px;">
                <a href="login.php" class="btn btn--primary">Se connecter</a>
            </p>
        <?php endif; ?>

        <?php if (!$validToken && $messageType !== 'success'): ?>
            <p class="muted">
                <a href="forgot-password.php">Demander un nouveau lien</a> | 
                <a href="login.php">Retour à la connexion</a>
            </p>
        <?php endif; ?>
    </main>
</body>
</html>