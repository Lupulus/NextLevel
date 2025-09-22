<?php
session_start();
require_once __DIR__ . "/bdd.php"; // Connexion à PostgreSQL via PDO

echo "<pre>";
echo "DEBUG: register_action.php exécuté ✅\n";



if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../authentification/register.php");
    exit;
}

// Récupération et nettoyage des données
$email    = trim($_POST['email'] ?? '');
$prenom   = trim($_POST['firstname'] ?? '');
$nom      = trim($_POST['name'] ?? '');
$pseudo   = trim($_POST['pseudo'] ?? '');
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm'] ?? '';

$errors = [];
$old = [
    'email' => $email,
    'firstname' => $prenom,
    'name' => $nom,
    'pseudo' => $pseudo
];

// --- VALIDATIONS ---
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Adresse e-mail invalide.";
}
if ($password !== $confirm) {
    $errors[] = "Les mots de passe ne correspondent pas.";
}
if (strlen($prenom) < 3) {
    $errors[] = "Le prénom doit contenir au moins 3 caractères.";
}
if (strlen($nom) < 3) {
    $errors[] = "Le nom doit contenir au moins 3 caractères.";
}
if (strlen($pseudo) < 3) {
    $errors[] = "Le pseudo doit contenir au moins 3 caractères.";
}
if (strlen($password) < 6) {
    $errors[] = "Le mot de passe doit contenir au moins 6 caractères.";
}

// Si erreurs → retour au formulaire
if (!empty($errors)) {
    $_SESSION['register_errors'] = $errors;
    $_SESSION['register_old'] = $old;
    header("Location: ../authentification/register.php");
    exit;
}

try {
    // Vérifier si email ou pseudo existent déjà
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

    // ✅ Insertion sans rôle
    $insert = $pdo->prepare("INSERT INTO utilisateurs (email, prenom, nom, pseudo, password)
                             VALUES (:email, :prenom, :nom, :pseudo, :password)");
    $insert->execute([
        ":email" => $email,
        ":prenom" => $prenom,
        ":nom" => $nom,
        ":pseudo" => $pseudo,
        ":password" => $hashedPassword
    ]);

    // Redirection vers login avec message de succès
    header("Location: ../authentification/login.php?success=1");
    exit;

} catch (PDOException $e) {
    $_SESSION['register_errors'] = ["Erreur serveur : " . htmlspecialchars($e->getMessage())];
    $_SESSION['register_old'] = $old;
    header("Location: ../authentification/register.php");
    exit;
}
