<?php
declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../bdd/bdd.php';

function require_login(): array {
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(['success' => false, 'error' => 'Connexion requise']);
        exit;
    }
    $userId = (int) $_SESSION['user_id'];
    $role = $_SESSION['role'] ?? 'membre';
    return [$userId, $role];
}

try {
    $action = $_POST['action'] ?? null;
    if (!$action) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Action manquante']);
        exit;
    }

    if ($action === 'create') {
        [$userId, $role] = require_login();
        $contenu = trim((string)($_POST['contenu'] ?? ''));
        $jeuId = (int)($_POST['jeu_id'] ?? 0);
        if ($jeuId <= 0 || $contenu === '') {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Paramètres invalides']);
            exit;
        }
        // Vérification de vulgarité côté serveur (case-insensitive, variantes avec séparateurs)
        $plain = strip_tags($contenu);
        // Charger la liste depuis config/profanity.json avec fallback
        $words = ['con','connard','pute','merde','fdp','salope','batard','encule','abruti','idiot','imbecile'];
        $jsonPath = __DIR__ . '/../config/profanity.json';
        if (file_exists($jsonPath)) {
            $data = json_decode((string)file_get_contents($jsonPath), true);
            if (is_array($data)) {
                if (isset($data['words']) && is_array($data['words'])) {
                    $words = $data['words'];
                } elseif (!isset($data['words'])) {
                    // Format: tableau simple
                    $words = $data;
                }
            }
        }

        // Helpers de normalisation et détection
        $normalize = function(string $s): string {
            $s = mb_strtolower($s, 'UTF-8');
            // Essayer de translitérer les accents (fallback si indisponible)
            if (function_exists('iconv')) {
                $t = @iconv('UTF-8', 'ASCII//TRANSLIT', $s);
                if ($t !== false) {
                    $s = $t;
                }
            }
            // Supprimer tout ce qui est marque diacritique résiduelle
            $s = preg_replace('/[\x{0300}-\x{036f}]/u', '', $s);
            return $s;
        };
        $escape = function(string $s): string {
            return preg_quote($s, '/');
        };
        $containsProfanity = function(string $text) use ($words, $normalize, $escape): bool {
            $t = $normalize($text);
            foreach ($words as $w) {
                if (!$w) { continue; }
                $nw = $normalize((string)$w);
                $letters = preg_split('//u', $nw, -1, PREG_SPLIT_NO_EMPTY);
                $pattern = '/' . implode('[^a-z]*', array_map($escape, $letters)) . '/i';
                if (preg_match($pattern, $t)) {
                    return true;
                }
            }
            return false;
        };

        if ($containsProfanity($plain)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Contenu vulgaire détecté']);
            exit;
        }
        $stmt = $pdo->prepare('INSERT INTO Commentaire (jeu_id, user_id, contenu, created_at) VALUES (:jeu_id, :user_id, :contenu, NOW())');
        $stmt->execute([
            ':jeu_id' => $jeuId,
            ':user_id' => $userId,
            ':contenu' => $contenu,
        ]);
        $newId = (int) $pdo->lastInsertId();
        // Renvoyer infos utilisateur
        $pseudo = null;
        $stmt2 = $pdo->prepare('SELECT pseudo FROM utilisateurs WHERE id = :id');
        $stmt2->execute([':id' => $userId]);
        $pseudo = ($row = $stmt2->fetch(PDO::FETCH_ASSOC)) ? $row['pseudo'] : null;
        echo json_encode([
            'success' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'current_user_pseudo' => $pseudo,
            'current_user_role' => $role,
            'comment_id' => $newId
        ]);
        exit;
    }

    if ($action === 'delete') {
        [$userId, $role] = require_login();
        $commentId = (int)($_POST['comment_id'] ?? 0);
        if ($commentId <= 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Identifiant de commentaire invalide']);
            exit;
        }
        // Vérifier propriétaire
        $stmt = $pdo->prepare('SELECT user_id FROM Commentaire WHERE id = :id');
        $stmt->execute([':id' => $commentId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            http_response_code(404);
            echo json_encode(['success' => false, 'error' => 'Commentaire introuvable']);
            exit;
        }
        $ownerId = (int) $row['user_id'];
        if (!($role === 'admin' || $ownerId === $userId)) {
            http_response_code(403);
            echo json_encode(['success' => false, 'error' => 'Non autorisé à supprimer ce commentaire']);
            exit;
        }
        $stmt = $pdo->prepare('DELETE FROM Commentaire WHERE id = :id');
        $stmt->execute([':id' => $commentId]);
        echo json_encode(['success' => true]);
        exit;
    }

    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Action inconnue']);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Erreur serveur', 'details' => $e->getMessage()]);
}
