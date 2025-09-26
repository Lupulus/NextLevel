<?php
session_start();
require_once __DIR__ . '/../bdd/bdd.php';
require_once __DIR__ . '/../includes/EmailService.php';
require_once __DIR__ . '/../includes/Logger.php';

$message = '';
$messageType = '';

// Fonction de vérification reCAPTCHA
function verifyRecaptcha($recaptchaResponse) {
    Logger::logRecaptcha('DEBUG', 'Début de la vérification reCAPTCHA (mot de passe oublié)', [
        'response_length' => strlen($recaptchaResponse),
        'remote_ip' => $_SERVER['REMOTE_ADDR']
    ]);
    
    $config = require __DIR__ . '/../config/email.php';
    $secretKey = $config['recaptcha']['secret_key'];
    
    if (empty($recaptchaResponse)) {
        Logger::logRecaptcha('WARNING', 'Réponse reCAPTCHA vide (mot de passe oublié)');
        return false;
    }
    
    $url = 'https://www.google.com/recaptcha/api/siteverify';
    $data = [
        'secret' => $secretKey,
        'response' => $recaptchaResponse,
        'remoteip' => $_SERVER['REMOTE_ADDR']
    ];
    
    Logger::logRecaptcha('DEBUG', 'Envoi de la requête à Google reCAPTCHA (mot de passe oublié)', [
        'url' => $url,
        'remote_ip' => $_SERVER['REMOTE_ADDR']
    ]);
    
    $options = [
        'http' => [
            'header' => "Content-type: application/x-www-form-urlencoded\r\n",
            'method' => 'POST',
            'content' => http_build_query($data)
        ]
    ];
    
    $context = stream_context_create($options);
    $result = file_get_contents($url, false, $context);
    
    if ($result === false) {
        Logger::logRecaptcha('ERROR', 'Échec de la requête vers Google reCAPTCHA (mot de passe oublié)');
        return false;
    }
    
    $resultJson = json_decode($result);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        Logger::logRecaptcha('ERROR', 'Erreur de décodage JSON de la réponse Google (mot de passe oublié)', [
            'json_error' => json_last_error_msg(),
            'raw_response' => $result
        ]);
        return false;
    }
    
    $success = $resultJson->success ?? false;
    
    if ($success) {
        Logger::logRecaptcha('INFO', 'Vérification reCAPTCHA réussie (mot de passe oublié)', [
            'score' => $resultJson->score ?? 'N/A',
            'action' => $resultJson->action ?? 'N/A'
        ]);
    } else {
        Logger::logRecaptcha('WARNING', 'Vérification reCAPTCHA échouée (mot de passe oublié)', [
            'error_codes' => $resultJson->{'error-codes'} ?? [],
            'response' => $resultJson
        ]);
    }
    
    return $success;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $recaptchaResponse = $_POST['g-recaptcha-response'] ?? '';
    
    Logger::debug('PASSWORD_RESET', 'Début du processus de réinitialisation de mot de passe', [
        'email' => $email,
        'has_recaptcha_response' => !empty($recaptchaResponse)
    ]);
    
    // Validation
    if (empty($email)) {
        Logger::warning('PASSWORD_RESET', 'Email vide lors de la demande de réinitialisation');
        $message = "Veuillez saisir votre adresse e-mail.";
        $messageType = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        Logger::warning('PASSWORD_RESET', 'Email invalide lors de la demande de réinitialisation', ['email' => $email]);
        $message = "Adresse e-mail invalide.";
        $messageType = 'error';
    } elseif (!verifyRecaptcha($recaptchaResponse)) {
        Logger::logRecaptcha('ERROR', 'Validation reCAPTCHA échouée lors de la demande de réinitialisation');
        $message = "Veuillez valider le CAPTCHA.";
        $messageType = 'error';
    } else {
        try {
            // Vérifier si l'utilisateur existe et est vérifié
            $stmt = $pdo->prepare("SELECT id, prenom, nom, email_verified FROM utilisateurs WHERE email = :email");
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch();
            
            if ($user) {
                if (!$user['email_verified']) {
                    $message = "Votre compte n'est pas encore vérifié. Vérifiez votre e-mail d'inscription.";
                    $messageType = 'error';
                } else {
                    // Générer un token de réinitialisation
                    $emailService = new EmailService();
                    $resetToken = $emailService->generateToken();
                    $resetExpires = date('Y-m-d H:i:s', strtotime('+1 hour'));
                    
                    // Sauvegarder le token en base
                    $updateStmt = $pdo->prepare("
                        UPDATE utilisateurs 
                        SET password_reset_token = :token, 
                            password_reset_expires = :expires 
                        WHERE id = :id
                    ");
                    $updateStmt->execute([
                        'token' => $resetToken,
                        'expires' => $resetExpires,
                        'id' => $user['id']
                    ]);
                    
                    // Envoyer l'e-mail
                    if ($emailService->sendPasswordResetEmail($email, $user['prenom'], $resetToken)) {
                        $message = "Un e-mail de réinitialisation a été envoyé à votre adresse. Vérifiez votre boîte de réception.";
                        $messageType = 'success';
                    } else {
                        $message = "Erreur lors de l'envoi de l'e-mail. Veuillez réessayer plus tard.";
                        $messageType = 'error';
                    }
                }
            } else {
                // Pour des raisons de sécurité, on affiche le même message même si l'utilisateur n'existe pas
                $message = "Si cette adresse e-mail est associée à un compte, vous recevrez un e-mail de réinitialisation.";
                $messageType = 'success';
            }
        } catch (PDOException $e) {
            $message = "Erreur serveur. Veuillez réessayer plus tard.";
            $messageType = 'error';
            error_log("Erreur forgot-password: " . $e->getMessage());
        }
    }
}

// Récupérer la configuration reCAPTCHA
$config = require __DIR__ . '/../config/email.php';
$recaptchaSiteKey = $config['recaptcha']['site_key'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié — NextLevel</title>
    <link rel="stylesheet" href="../css/styles-authentification.css">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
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
        <h1 class="connexion">Mot de passe oublié</h1>

        <?php if ($message): ?>
            <div class="alert <?= $messageType ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <form class="auth-form" method="post">
            <p style="text-align: left; color: #6b7280; margin-bottom: 20px;">
                Saisissez votre adresse e-mail et nous vous enverrons un lien pour réinitialiser votre mot de passe.
            </p>

            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" name="email" 
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                   placeholder="exemple@mail.com" required />

            <!-- reCAPTCHA -->
            <div class="g-recaptcha" data-sitekey="<?= htmlspecialchars($recaptchaSiteKey) ?>" style="margin: 20px 0;"></div>

            <button class="btn btn--primary" type="submit">Envoyer le lien de réinitialisation</button>
        </form>

        <p class="muted">
            <a href="login.php">← Retour à la connexion</a> | 
            <a href="register.php">Créer un compte</a>
        </p>
    </main>
</body>
</html>