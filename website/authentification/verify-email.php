<?php
session_start();
require_once __DIR__ . '/../bdd/bdd.php';

$message = '';
$messageType = 'error';

if (isset($_GET['token'])) {
    $token = $_GET['token'];
    
    try {
        // Vérifier si le token existe et n'est pas expiré
        $stmt = $pdo->prepare("
            SELECT id, email, prenom, email_verification_expires 
            FROM utilisateurs 
            WHERE email_verification_token = :token 
            AND email_verified = FALSE
        ");
        $stmt->execute(['token' => $token]);
        $user = $stmt->fetch();
        
        if ($user) {
            // Vérifier si le token n'est pas expiré
            $now = new DateTime();
            $expires = new DateTime($user['email_verification_expires']);
            
            if ($now <= $expires) {
                // Activer le compte
                $updateStmt = $pdo->prepare("
                    UPDATE utilisateurs 
                    SET email_verified = TRUE, 
                        email_verification_token = NULL, 
                        email_verification_expires = NULL 
                    WHERE id = :id
                ");
                $updateStmt->execute(['id' => $user['id']]);
                
                $message = "Félicitations {$user['prenom']} ! Votre compte a été vérifié avec succès. Vous pouvez maintenant vous connecter.";
                $messageType = 'success';
            } else {
                $message = "Ce lien de vérification a expiré. Veuillez vous inscrire à nouveau.";
            }
        } else {
            $message = "Lien de vérification invalide ou compte déjà vérifié.";
        }
    } catch (PDOException $e) {
        $message = "Erreur lors de la vérification : " . htmlspecialchars($e->getMessage());
    }
} else {
    $message = "Aucun token de vérification fourni.";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérification d'e-mail — NextLevel</title>
    <link rel="stylesheet" href="../css/styles-authentification.css">
    <link rel="stylesheet" href="../css/styles-email.css">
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
        <div class="verification-result <?= $messageType ?>">
            <div class="icon">
                <?= $messageType === 'success' ? '✅' : '❌' ?>
            </div>
            
            <h2>
                <?= $messageType === 'success' ? 'Vérification réussie !' : 'Erreur de vérification' ?>
            </h2>
            
            <p><?= htmlspecialchars($message) ?></p>
            
            <div class="btn-container">
                <?php if ($messageType === 'success'): ?>
                    <a href="login.php" class="btn">Se connecter</a>
                <?php else: ?>
                    <a href="register.php" class="btn">S'inscrire à nouveau</a>
                    <a href="login.php" class="btn" style="background: #6c757d; margin-left: 10px;">Retour à la connexion</a>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>