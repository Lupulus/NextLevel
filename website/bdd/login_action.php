<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once "bdd.php"; // connexion a la bdd

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (!$email || !$password) {
    $_SESSION['error'] = "Veuillez remplir tous les champs.";
    header('Location:../authentification/login.php');
    exit;
}

// requete prepare pour chercher l'utilisateur
$stmt = $pdo->prepare("SELECT id, nom, prenom, pseudo, email, mot_de_passe, role, email_verified FROM utilisateurs WHERE email = :email LIMIT 1");
$stmt->execute(['email' => $email]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['mot_de_passe'])) {  // verification mot de passe
    // Vérifier si l'email est vérifié
    if (!$user['email_verified']) {
        $_SESSION['error'] = "Veuillez vérifier votre adresse e-mail avant de vous connecter. Consultez votre boîte de réception.";
        header('Location: ../authentification/login.php');
        exit;
    }
    
    // connexion reussite
    session_regenerate_id(true);

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_nom'] = $user['nom'];
    $_SESSION['user_prenom'] = $user['prenom'];
    $_SESSION['user_pseudo'] = $user['pseudo'];
    $_SESSION['role']     = $user['role'] ?: 'membre';
    header('Location: ../index.php'); // Redirection vers accueil
    exit;
} else {
    $_SESSION['error'] = "Email ou mot de passe incorrect.";
    header('Location: ../authentification/login.php');
    exit;
}
