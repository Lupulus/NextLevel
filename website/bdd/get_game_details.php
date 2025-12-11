<?php
declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../bdd/bdd.php'; // suppose une connexion PDO $pdo

try {
    if (!isset($_GET['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Paramètre id manquant']);
        exit;
    }
    $id = (int) $_GET['id'];
    if ($id <= 0) {
        http_response_code(400);
        echo json_encode(['error' => 'Identifiant de jeu invalide']);
        exit;
    }

    // Incrémenter la vue
    $stmt = $pdo->prepare('UPDATE jeux SET vue = COALESCE(vue,0) + 1 WHERE id = :id');
    $stmt->execute([':id' => $id]);

    // Récupérer le jeu
    $stmt = $pdo->prepare('SELECT id, titre, categorie, note_moyenne, date_sortie, plateformes, developpeur, editeur, description, image_url, vue FROM jeux WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $game = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$game) {
        http_response_code(404);
        echo json_encode(['error' => 'Jeu introuvable']);
        exit;
    }

    // Récupérer commentaires
    // Table attendue: Commentaire (id, jeu_id, user_id, contenu, created_at)
    $sql = 'SELECT c.id, c.jeu_id, c.user_id, c.contenu, c.created_at, u.pseudo, u.role
            FROM Commentaire c
            LEFT JOIN utilisateurs u ON u.id = c.user_id
            WHERE c.jeu_id = :id
            ORDER BY c.created_at ASC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    $comments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $current_user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
    $current_role = isset($_SESSION['role']) ? $_SESSION['role'] : null; // 'admin' ou 'membre'
    $is_admin = $current_role === 'admin';

    echo json_encode([
        'game' => $game,
        'comments' => $comments,
        'current_user_id' => $current_user_id,
        'is_admin' => $is_admin,
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erreur serveur', 'details' => $e->getMessage()]);
}
