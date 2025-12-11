<?php
header('Content-Type: application/json; charset=utf-8');
session_start();
require_once __DIR__ . '/bdd.php';
require_once __DIR__ . '/../includes/auth.php';

// Profanité (mêmes règles que comment_actions.php)
function normalize_text($s) {
  $s = mb_strtolower($s, 'UTF-8');
  $s = normalizer_normalize($s, Normalizer::FORM_D);
  $s = preg_replace('/[\p{Mn}]/u', '', $s);
  $s = preg_replace('/\s+/u', ' ', $s);
  return trim($s);
}

function build_pattern_from_word($w) {
  $w = normalize_text($w);
  $chars = preg_split('//u', $w, -1, PREG_SPLIT_NO_EMPTY);
  $flex = array_map(function($c){
    $c = preg_quote($c, '/');
    return $c . '[\*\._-]*';
  }, $chars);
  $flexible = implode('', $flex);
  return '/(^|[^a-z0-9])' . $flexible . '([^a-z0-9]|$)/i';
}

function load_profanity_words() {
  $path = __DIR__ . '/../config/profanity.json';
  if (is_readable($path)) {
    $raw = file_get_contents($path);
    $json = json_decode($raw, true);
    if (is_array($json)) return isset($json['words']) ? $json['words'] : $json;
  }
  return ['con','connard','pute','merde','fdp','salope','batard','encule','abruti','idiot','imbecile'];
}

function contains_profanity($text) {
  $t = normalize_text($text);
  $words = load_profanity_words();
  foreach ($words as $w) {
    $rx = build_pattern_from_word($w);
    if (preg_match($rx, $t)) return true;
  }
  return false;
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($method === 'POST' && $action === 'create') {
  if (!is_logged_in()) { echo json_encode(['success' => false, 'error' => 'not_logged_in']); exit; }
  $astuce_id = isset($_POST['astuce_id']) ? (int)$_POST['astuce_id'] : 0;
  $contenu = trim($_POST['contenu'] ?? '');
  if ($astuce_id <= 0 || $contenu === '') { echo json_encode(['success' => false, 'error' => 'bad_params']); exit; }
  if (contains_profanity($contenu)) { echo json_encode(['success' => false, 'error' => 'profanity']); exit; }
  try {
    $user_id = (int)($_SESSION['user_id'] ?? 0);
$ins = $pdo->prepare('INSERT INTO commentaire (astuce_id, user_id, contenu, created_at) VALUES (:aid, :uid, :txt, NOW())');
    $ins->execute([':aid' => $astuce_id, ':uid' => $user_id, ':txt' => $contenu]);
    $cid = (int)$pdo->lastInsertId();
    $u = $pdo->prepare('SELECT pseudo FROM utilisateurs WHERE id = :uid');
    $u->execute([':uid' => $user_id]);
    $pseudo = $u->fetchColumn() ?: 'Vous';
    echo json_encode(['success' => true, 'comment' => ['id' => $cid, 'pseudo' => $pseudo, 'created_at' => date('Y-m-d H:i'), 'contenu' => $contenu]]);
  } catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'server_error']);
  }
  exit;
}

if ($method === 'POST' && $action === 'delete') {
  if (!is_logged_in()) { echo json_encode(['success' => false, 'error' => 'not_logged_in']); exit; }
  $comment_id = isset($_POST['comment_id']) ? (int)$_POST['comment_id'] : 0;
  if ($comment_id <= 0) { echo json_encode(['success' => false, 'error' => 'bad_params']); exit; }
  try {
$s = $pdo->prepare('SELECT user_id FROM commentaire WHERE id = :id');
    $s->execute([':id' => $comment_id]);
    $uid = (int)($s->fetchColumn() ?: 0);
    $curId = (int)($_SESSION['user_id'] ?? 0);
    if ($uid !== $curId && !is_admin()) { echo json_encode(['success' => false, 'error' => 'forbidden']); exit; }
$d = $pdo->prepare('DELETE FROM commentaire WHERE id = :id');
    $d->execute([':id' => $comment_id]);
    echo json_encode(['success' => true]);
  } catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'server_error']);
  }
  exit;
}

echo json_encode(['success' => false, 'error' => 'unknown_action']);
