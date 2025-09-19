<?php
//connexion a la base Postgre
$host = "192.168.3.126";
$port = "5432";
$dbname = "postgres";
$user = "postgres";
$password = "admin";

try {
    // connexion avec PDO
    $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // erreur : exeption
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    // si erreur arret du script
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
