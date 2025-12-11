<?php
header('Content-Type: application/json; charset=utf-8');
session_start();
require_once __DIR__ . '/bdd.php';
require_once __DIR__ . '/../includes/auth.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
  echo json_encode(['error' => 'invalid_id']);
  exit;
}

try {
  // Incrémenter vues
  $u = $pdo->prepare('UPDATE astuces SET vue = COALESCE(vue,0) + 1 WHERE id = :id');
  $u->execute([':id' => $id]);

  // Détails astuce
  $s = $pdo->prepare('SELECT id, titre, image_url, categorie, description, vue, created_at, created_by FROM astuces WHERE id = :id');
  $s->execute([':id' => $id]);
  $astuce = $s->fetch(PDO::FETCH_ASSOC);
  if (!$astuce) { echo json_encode(['error' => 'not_found']); exit; }

  // Commentaires d'astuce
$c = $pdo->prepare('SELECT c.id, c.contenu, c.created_at, c.user_id, u.pseudo FROM commentaire c LEFT JOIN utilisateurs u ON c.user_id = u.id WHERE c.astuce_id = :id ORDER BY c.id DESC');
  $c->execute([':id' => $id]);
  $comments = $c->fetchAll(PDO::FETCH_ASSOC) ?: [];

  $user = [ 'logged_in' => is_logged_in() ];
  if ($user['logged_in']) {
    $user['user_id'] = $_SESSION['user_id'] ?? null;
    $user['pseudo'] = $_SESSION['user_pseudo'] ?? null;
    $user['is_admin'] = is_admin();
  }

  echo json_encode(['astuce' => $astuce, 'comments' => $comments, 'user' => $user]);
} catch (Exception $e) {
  echo json_encode(['error' => 'server_error']);
}
