<?php
// bdd/logout_action.php
// Script de déconnexion

session_start();

// Détruire toutes les variables de session
$_SESSION = array();

// Si on veut détruire complètement la session, effacer aussi le cookie de session
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Détruire la session
session_destroy();

// Rediriger vers la page d'accueil
header('Location: ../index.php');
exit;
?>