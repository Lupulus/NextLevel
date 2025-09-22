<?php
session_start();
require_once "bdd.php"; // Connexion a la BDD 

// Vérifier si on a bien recu les données via POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../authentification/register.php");
    exit;
}

// Récupération des donné
$email    = trim($_POST['email'] ?? '');
$prenom   = trim($_POST['firstname'] ?? '');
$nom      = trim($_POST['name'] ?? '');
$pseudo   = trim($_POST['pseudo'] ?? '');
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm'] ?? '';

$errors = [];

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

if (!empty($errors)) {
    // Sauvegarder les erreurs dans la session
    $_SESSION['register_errors'] = $errors;
    header("Location: ../authentification/register.php");
    exit;
}

try {
    // Email ou pseudo  utilisés
    $check = $pdo->prepare("SELECT 1 FROM users WHERE email = :email OR pseudo = :pseudo LIMIT 1");
    $check->execute([":email" => $email, ":pseudo" => $pseudo]);

    if ($check->rowCount() > 0) {
        $_SESSION['register_errors'] = ["Cet e-mail ou ce pseudo est déjà utilisé."];
        header("Location: ../authentification/register.php");
        exit;
    }

    // Hasher le mot de passe
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // Insérer l'utilisateur dans la table
    $insert = $pdo->prepare("INSERT INTO utilisateurs (email, prenom, nom, pseudo, password) 
                             VALUES (:email, :prenom, :nom, :pseudo, :password)");
    $insert->execute([
        ":email"    => $email,
        ":prenom"   => $prenom,
        ":nom"      => $nom,
        ":pseudo"   => $pseudo,
        ":password" => $hashedPassword
    ]);

    // Redirection vers login.php avec un message de succès
    header("Location: login.php?success=1");
    exit;

} catch (PDOException $e) {
    $_SESSION['register_errors'] = ["Erreur serveur : " . htmlspecialchars($e->getMessage())];
    header("Location: ../authentification/register.php");
    exit;
}
