<?php
// Connexion à la base MySQL (phpMyAdmin)
$host = "localhost";
$port = "3306";
$dbname = "nextlevel_db";
$user = "nextlevel";
$password = "nextlevel";

try {
    // Connexion avec PDO (MySQL)
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
} catch (PDOException $e) {
    // Arrêter le script en cas d'erreur
    die("Erreur de connexion MySQL : " . $e->getMessage());
}
