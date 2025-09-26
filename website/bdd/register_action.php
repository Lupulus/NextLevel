<?php
session_start();
require_once __DIR__ . "/bdd.php"; // Connexion a postgre
require_once __DIR__ . "/../includes/EmailService.php";
require_once __DIR__ . "/../includes/Logger.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../authentification/register.php");
    exit;
}

// Vérification reCAPTCHA
function verifyRecaptcha($recaptchaResponse) {
    Logger::logRecaptcha('DEBUG', 'Début de la vérification reCAPTCHA', [
        'response_length' => strlen($recaptchaResponse),
        'remote_ip' => $_SERVER['REMOTE_ADDR']
    ]);
    
    $config = require __DIR__ . '/../config/email.php';
    $secretKey = $config['recaptcha']['secret_key'];
    
    if (empty($recaptchaResponse)) {
        Logger::logRecaptcha('WARNING', 'Réponse reCAPTCHA vide');
        return false;
    }
    
    $url = 'https://www.google.com/recaptcha/api/siteverify';
    $data = [
        'secret' => $secretKey,
        'response' => $recaptchaResponse,
        'remoteip' => $_SERVER['REMOTE_ADDR']
    ];
    
    Logger::logRecaptcha('DEBUG', 'Envoi de la requête à Google reCAPTCHA', [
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
        Logger::logRecaptcha('ERROR', 'Échec de la requête vers Google reCAPTCHA');
        return false;
    }
    
    $resultJson = json_decode($result);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        Logger::logRecaptcha('ERROR', 'Erreur de décodage JSON de la réponse Google', [
            'json_error' => json_last_error_msg(),
            'raw_response' => $result
        ]);
        return false;
    }
    
    $success = $resultJson->success ?? false;
    
    if ($success) {
        Logger::logRecaptcha('INFO', 'Vérification reCAPTCHA réussie', [
            'score' => $resultJson->score ?? 'N/A',
            'action' => $resultJson->action ?? 'N/A'
        ]);
    } else {
        Logger::logRecaptcha('WARNING', 'Vérification reCAPTCHA échouée', [
            'error_codes' => $resultJson->{'error-codes'} ?? [],
            'response' => $resultJson
        ]);
    }
    
    return $success;
}

// Récupération et nettoyage des données
$email    = trim($_POST['email'] ?? '');
$prenom   = trim($_POST['firstname'] ?? '');
$nom      = trim($_POST['name'] ?? '');
$pseudo   = trim($_POST['pseudo'] ?? '');
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm'] ?? '';
$recaptchaResponse = $_POST['g-recaptcha-response'] ?? '';

$errors = [];
$old = [
    'email' => $email,
    'firstname' => $prenom,
    'name' => $nom,
    'pseudo' => $pseudo
];

// --- VALIDATIONS ---
Logger::debug('REGISTRATION', 'Début des validations d\'inscription', [
    'email' => $email,
    'pseudo' => $pseudo,
    'has_recaptcha_response' => !empty($recaptchaResponse)
]);

if (!verifyRecaptcha($recaptchaResponse)) {
    Logger::logRecaptcha('ERROR', 'Validation reCAPTCHA échouée lors de l\'inscription');
    $errors[] = "Veuillez valider le CAPTCHA.";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Adresse e-mail invalide.";
if ($password !== $confirm) $errors[] = "Les mots de passe ne correspondent pas.";
if (strlen($prenom) < 3) $errors[] = "Le prénom doit contenir au moins 3 caractères.";
if (strlen($nom) < 3) $errors[] = "Le nom doit contenir au moins 3 caractères.";
if (strlen($pseudo) < 3) $errors[] = "Le pseudo doit contenir au moins 3 caractères.";
if (strlen($password) < 6) $errors[] = "Le mot de passe doit contenir au moins 6 caractères.";

if (!empty($errors)) {
    $_SESSION['register_errors'] = $errors;
    $_SESSION['register_old'] = $old;
    header("Location: ../authentification/register.php");
    exit;
}

try {
    // Vérifier si email ou pseudo existent deja
    $check = $pdo->prepare("SELECT 1 FROM utilisateurs WHERE email = :email OR pseudo = :pseudo LIMIT 1");
    $check->execute([":email" => $email, ":pseudo" => $pseudo]);

    if ($check->rowCount() > 0) {
        $_SESSION['register_errors'] = ["Cet e-mail ou ce pseudo est déjà utilisé."];
        $_SESSION['register_old'] = $old;
        header("Location: ../authentification/register.php");
        exit;
    }

    // Hasher le mot de passe
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // Générer le token de vérification
    $emailService = new EmailService();
    $verificationToken = $emailService->generateToken();
    $verificationExpires = date('Y-m-d H:i:s', strtotime('+24 hours'));

    $insert = $pdo->prepare("INSERT INTO utilisateurs (email, prenom, nom, pseudo, mot_de_passe, date_inscription, role, email_verified, email_verification_token, email_verification_expires)
                             VALUES (:email, :prenom, :nom, :pseudo, :mot_de_passe, NOW(), :role, FALSE, :token, :expires)");
    $insert->execute([
        ":email" => $email,
        ":prenom" => $prenom,
        ":nom" => $nom,
        ":pseudo" => $pseudo,
        ":mot_de_passe" => $hashedPassword,
        ":role" => "membre",
        ":token" => $verificationToken,
        ":expires" => $verificationExpires
    ]);

    // Envoyer l'e-mail de vérification
    if ($emailService->sendVerificationEmail($email, $prenom, $verificationToken)) {
        $_SESSION['register_success'] = "Inscription réussie ! Vérifiez votre e-mail pour activer votre compte.";
    } else {
        $_SESSION['register_success'] = "Inscription réussie ! Cependant, l'e-mail de vérification n'a pas pu être envoyé.";
        error_log("Erreur lors de l'envoi du mail à $email avec token $verificationToken");
    }

    header("Location: ../authentification/login.php");
    exit;

} catch (PDOException $e) {
    $_SESSION['register_errors'] = ["Erreur serveur : " . htmlspecialchars($e->getMessage())];
    $_SESSION['register_old'] = $old;
    header("Location: ../authentification/register.php");
    exit;
}
