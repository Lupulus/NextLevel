<?php
// administration.php

session_start();
require_once __DIR__ . '/../includes/auth.php';
require_admin('../authentification/login.php'); // si pas admin → login
require_once __DIR__ . '/../bdd/bdd.php';

// Détection du chemin courant (ex: /actu/actu.php)
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';

// Flags d’onglet actif (selon l’URL)
$isJeux      = $path === '/' || basename($path) === 'index.php';
$isActu      = str_contains($path, '/actu/');
$isBonsPlans = str_contains($path, '/bonsplans/');
$isAuth      = str_contains($path, '/authentification/');
$isAdmin     = basename($path) === 'administration.php';

// utilitaire classe active
function activeClass(bool $isActive): string { return $isActive ? ' is-active' : ''; }

// --- Gestion formulaire bannière ---
$configDir  = __DIR__ . '/../config';
$configFile = $configDir . '/banner.json';
if (!is_dir($configDir)) { mkdir($configDir, 0755, true); }

$msg = '';
// --- Gestion des fiches jeux (validation / édition) ---
$gameMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['game_action'])) {
  $action = $_POST['game_action'];
  $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
  if ($id <= 0) {
    $gameMsg = 'Identifiant de fiche invalide.';
  } else {
    try {
      if ($action === 'approve') {
        $stmt = $pdo->prepare("UPDATE jeux SET statut='approved' WHERE id=:id");
        $stmt->execute(['id' => $id]);
        $gameMsg = 'Fiche approuvée ✅';
      } elseif ($action === 'reject') {
        $stmt = $pdo->prepare("UPDATE jeux SET statut='rejected' WHERE id=:id");
        $stmt->execute(['id' => $id]);
        $gameMsg = 'Fiche rejetée ❌';
      } elseif ($action === 'delete') {
        // Supprimer aussi les commentaires associés à cette fiche jeu
        try {
          $pdo->beginTransaction();
          $delC = $pdo->prepare('DELETE FROM Commentaire WHERE jeu_id = :id');
          $delC->execute([':id' => $id]);
          $delJ = $pdo->prepare('DELETE FROM jeux WHERE id = :id');
          $delJ->execute([':id' => $id]);
          $pdo->commit();
          $gameMsg = 'Fiche supprimée 🗑️ (commentaires associés supprimés)';
        } catch (PDOException $e) {
          $pdo->rollBack();
          $gameMsg = "Erreur lors de la suppression de la fiche jeu.";
          error_log('admin delete game cascade error: ' . $e->getMessage());
        }
      } elseif ($action === 'update') {
        // Mettre à jour les champs éditables
        $fields = [
          'titre'        => trim($_POST['titre'] ?? ''),
          'date_sortie'  => trim($_POST['date_sortie'] ?? ''),
          'image_url'    => trim($_POST['image_url'] ?? ''),
          'note_moyenne' => trim($_POST['note_moyenne'] ?? ''),
          'categorie'    => trim($_POST['categorie'] ?? ''),
          'description'  => trim($_POST['description'] ?? ''),
          'plateformes'  => trim($_POST['plateformes'] ?? ''),
          'developpeur'  => trim($_POST['developpeur'] ?? ''),
          'editeur'      => trim($_POST['editeur'] ?? ''),
          'statut'       => trim($_POST['statut'] ?? 'pending'),
        ];
        $stmt = $pdo->prepare(
          "UPDATE jeux SET titre=:titre, date_sortie=:date_sortie, image_url=:image_url, note_moyenne=:note_moyenne, categorie=:categorie, description=:description, plateformes=:plateformes, developpeur=:developpeur, editeur=:editeur, statut=:statut WHERE id=:id"
        );
        $stmt->execute([
          'titre'        => $fields['titre'],
          'date_sortie'  => ($fields['date_sortie'] !== '' ? $fields['date_sortie'] : null),
          'image_url'    => ($fields['image_url'] !== '' ? $fields['image_url'] : null),
          'note_moyenne' => ($fields['note_moyenne'] !== '' ? $fields['note_moyenne'] : null),
          'categorie'    => $fields['categorie'],
          'description'  => ($fields['description'] !== '' ? $fields['description'] : null),
          'plateformes'  => ($fields['plateformes'] !== '' ? $fields['plateformes'] : null),
          'developpeur'  => ($fields['developpeur'] !== '' ? $fields['developpeur'] : null),
          'editeur'      => ($fields['editeur'] !== '' ? $fields['editeur'] : null),
          'statut'       => in_array($fields['statut'], ['pending','approved','rejected'], true) ? $fields['statut'] : 'pending',
          'id'           => $id,
        ]);
        $gameMsg = 'Fiche mise à jour ✏️';
      } else {
        $gameMsg = 'Action inconnue.';
      }
    } catch (PDOException $e) {
      $gameMsg = "Erreur lors de l'opération sur la fiche jeu.";
      error_log('admin jeux action error: ' . $e->getMessage());
    }
  }
}

// --- Gestion des fiches astuces (suppression avec commentaires associés) ---
$tipMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tip_action'])) {
  $action = $_POST['tip_action'];
  $id = isset($_POST['id']) ? (int)$_POST['id'] : (int)($_POST['tip_id'] ?? 0);
  if ($id <= 0) {
    $tipMsg = 'Identifiant d\'astuce invalide.';
  } else {
    try {
      if ($action === 'delete') {
        try {
          $pdo->beginTransaction();
          // Supprimer les commentaires liés à cette astuce
          $delC = $pdo->prepare('DELETE FROM Commentaire WHERE astuce_id = :id');
          $delC->execute([':id' => $id]);
          // Supprimer l\'astuce elle-même
          $delT = $pdo->prepare('DELETE FROM astuces WHERE id = :id');
          $delT->execute([':id' => $id]);
          $pdo->commit();
          $tipMsg = 'Astuce supprimée 🗑️ (commentaires associés supprimés)';
        } catch (PDOException $e) {
          $pdo->rollBack();
          $tipMsg = "Erreur lors de la suppression de l\'astuce.";
          error_log('admin delete tip cascade error: ' . $e->getMessage());
        }
      } else {
        $tipMsg = 'Action astuce inconnue.';
      }
    } catch (PDOException $e) {
      $tipMsg = "Erreur lors de l\'opération sur l\'astuce.";
      error_log('admin tip action error: ' . $e->getMessage());
    }
  }
}

// --- Gestion des fiches astuces (validation / édition) ---
$tipMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tip_action'])) {
  $action = $_POST['tip_action'];
  $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
  if ($id <= 0) {
    $tipMsg = 'Identifiant d\'astuce invalide.';
  } else {
    try {
      if ($action === 'approve') {
        $stmt = $pdo->prepare("UPDATE astuces SET statut='approved' WHERE id=:id");
        $stmt->execute(['id' => $id]);
        $tipMsg = 'Astuce approuvée ✅';
      } elseif ($action === 'reject') {
        $stmt = $pdo->prepare("UPDATE astuces SET statut='rejected' WHERE id=:id");
        $stmt->execute(['id' => $id]);
        $tipMsg = 'Astuce rejetée ❌';
      } elseif ($action === 'delete') {
        $stmt = $pdo->prepare("DELETE FROM astuces WHERE id=:id");
        $stmt->execute(['id' => $id]);
        $tipMsg = 'Astuce supprimée 🗑️';
      } elseif ($action === 'update') {
        $fields = [
          'titre'       => trim($_POST['titre'] ?? ''),
          'image_url'   => trim($_POST['image_url'] ?? ''),
          'categorie'   => trim($_POST['categorie'] ?? ''),
          'description' => trim($_POST['description'] ?? ''),
          'statut'      => trim($_POST['statut'] ?? 'draft'),
        ];
        $stmt = $pdo->prepare(
          "UPDATE astuces SET titre=:titre, image_url=:image_url, categorie=:categorie, description=:description, statut=:statut WHERE id=:id"
        );
        $stmt->execute([
          'titre'       => $fields['titre'],
          'image_url'   => ($fields['image_url'] !== '' ? $fields['image_url'] : null),
          'categorie'   => ($fields['categorie'] !== '' ? $fields['categorie'] : null),
          'description' => ($fields['description'] !== '' ? $fields['description'] : null),
          'statut'      => in_array($fields['statut'], ['draft','pending','approved','rejected'], true) ? $fields['statut'] : 'draft',
          'id'          => $id,
        ]);
        $tipMsg = 'Astuce mise à jour ✏️';
      } else {
        $tipMsg = 'Action inconnue.';
      }
    } catch (PDOException $e) {
      $tipMsg = "Erreur lors de l'opération sur la fiche astuce.";
      error_log('admin astuces action error: ' . $e->getMessage());
    }
  }
}

// --- Gestion des UTILISATEURS (recherche / modification rôle & pseudo / suppression) ---
$userMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_action'])) {
  $action = $_POST['user_action'];
  $uid = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0;
  if ($uid <= 0) {
    $userMsg = "Identifiant utilisateur invalide.";
  } else {
    try {
      if ($action === 'update_role') {
        $role = trim($_POST['role'] ?? 'membre');
        if (!in_array($role, ['membre','admin'], true)) $role = 'membre';
        $stmt = $pdo->prepare("UPDATE utilisateurs SET role = :role WHERE id = :id");
        $stmt->execute(['role' => $role, 'id' => $uid]);
        $userMsg = "Rôle mis à jour ✅";
      } elseif ($action === 'update_pseudo') {
        $pseudo = trim($_POST['pseudo'] ?? '');
        if (strlen($pseudo) < 3) {
          $userMsg = "Le pseudo doit contenir au moins 3 caractères.";
        } else {
          // Vérifier l'unicité
          $chk = $pdo->prepare("SELECT id FROM utilisateurs WHERE pseudo = :p AND id != :id LIMIT 1");
          $chk->execute(['p' => $pseudo, 'id' => $uid]);
          if ($chk->fetch()) {
            $userMsg = "Ce pseudo est déjà utilisé.";
          } else {
            $stmt = $pdo->prepare("UPDATE utilisateurs SET pseudo = :pseudo WHERE id = :id");
            $stmt->execute(['pseudo' => $pseudo, 'id' => $uid]);
            $userMsg = "Pseudo mis à jour ✅";
          }
        }
      } elseif ($action === 'delete_user') {
        $stmt = $pdo->prepare("DELETE FROM utilisateurs WHERE id = :id");
        $stmt->execute(['id' => $uid]);
        $userMsg = "Utilisateur supprimé 🗑️";
      } else {
        $userMsg = "Action utilisateur inconnue.";
      }
    } catch (PDOException $e) {
      $userMsg = "Erreur lors de l'opération utilisateur.";
      error_log('admin user action error: ' . $e->getMessage());
    }
  }
}

// Récupérer la liste des fiches jeux
$games = [];
try {
  $q = $pdo->query("SELECT j.*, u.pseudo AS auteur FROM jeux j LEFT JOIN utilisateurs u ON u.id = j.created_by ORDER BY FIELD(j.statut,'pending','approved','rejected'), j.created_at DESC");
  $games = $q->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
  error_log('admin jeux list error: ' . $e->getMessage());
}

// Récupérer la liste des fiches astuces
$tips = [];
try {
  $q = $pdo->query("SELECT a.*, u.pseudo AS auteur, j.titre AS jeu_titre FROM astuces a LEFT JOIN utilisateurs u ON u.id = a.created_by LEFT JOIN jeux j ON j.id = a.jeu_id ORDER BY FIELD(a.statut,'draft','pending','approved','rejected'), a.created_at DESC");
  $tips = $q->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
  error_log('admin astuces list error: ' . $e->getMessage());
}

// Rechercher des utilisateurs pour l'administration
$users = [];
try {
  $q = trim($_GET['q'] ?? '');
  if ($q !== '') {
    $like = '%' . $q . '%';
    $stmt = $pdo->prepare("SELECT id, pseudo, email, prenom, nom, role, date_inscription FROM utilisateurs
                           WHERE pseudo LIKE :q OR email LIKE :q OR prenom LIKE :q OR nom LIKE :q
                           ORDER BY date_inscription DESC LIMIT 50");
    $stmt->execute(['q' => $like]);
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
  } else {
    $stmt = $pdo->query("SELECT id, pseudo, email, prenom, nom, role, date_inscription FROM utilisateurs
                         ORDER BY date_inscription DESC LIMIT 20");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
} catch (PDOException $e) {
  error_log('admin users list error: ' . $e->getMessage());
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['banner_home_url'])) {
  $url = trim($_POST['banner_home_url']);

  // booléen preview activée ?
  $previewEnabled = isset($_POST['preview_enabled']) ? true : false;

  // valeurs de cadrage
  $posX = isset($_POST['pos_x']) ? max(0, min(100, (int)$_POST['pos_x'])) : 50; // %
  $posY = isset($_POST['pos_y']) ? max(0, min(100, (int)$_POST['pos_y'])) : 50; // %
  $zoom = isset($_POST['zoom'])  ? max(100, min(300, (int)$_POST['zoom']))  : 100; // %

  $isValid = filter_var($url, FILTER_VALIDATE_URL) || preg_match('~^(\/|assets\/)~', $url);
  if ($isValid) {
    $data = [
      'page_slug'       => 'home',
      'image_url'       => $url,
      'alt_text'        => 'Bannière NextLevel',
      'preview_enabled' => $previewEnabled,
      'pos_x'           => $posX,  // 0-100 (%)
      'pos_y'           => $posY,  // 0-100 (%)
      'zoom'            => $zoom,  // 100-300 (%)
      'updated_at'      => date('c'),
    ];
    file_put_contents($configFile, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    $msg = "Bannière enregistrée ✅";
  } else {
    $msg = "URL invalide ❌ (utilise une URL absolue https://… ou un chemin relatif /assets/…)";
  }
}

$current = file_exists($configFile) ? json_decode(file_get_contents($configFile), true) : null;

// valeurs par défaut affichage
$curUrl   = $current['image_url']       ?? '';
$curPrev  = $current['preview_enabled'] ?? false;
$curPosX  = $current['pos_x']           ?? 50;
$curPosY  = $current['pos_y']           ?? 50;
$curZoom  = $current['zoom']            ?? 100;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Administration — NextLevel</title>
  <link rel="stylesheet" href="../css/styles-administration.css" />
</head>
<body>
  <!-- Top Nav -->
  <?php include __DIR__ . '/../includes/navbar.php'; ?>

  <!-- Contenu -->
  <main class="container content">
    <h1>Administration</h1>

    <?php if ($msg): ?>
      <div class="alert <?= str_starts_with($msg, 'Bannière') ? 'ok' : 'error' ?>"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>
    <?php if ($gameMsg): ?>
      <div class="alert <?= str_contains($gameMsg, 'Erreur') ? 'error' : 'ok' ?>"><?= htmlspecialchars($gameMsg) ?></div>
    <?php endif; ?>
    <?php if ($tipMsg): ?>
      <div class="alert <?= str_contains($tipMsg, 'Erreur') ? 'error' : 'ok' ?>"><?= htmlspecialchars($tipMsg) ?></div>
    <?php endif; ?>
    <?php if ($userMsg): ?>
      <div class="alert <?= str_contains($userMsg, 'Erreur') ? 'error' : 'ok' ?>"><?= htmlspecialchars($userMsg) ?></div>
    <?php endif; ?>
    <?php if ($tipMsg): ?>
      <div class="alert <?= str_contains($tipMsg, 'Erreur') ? 'error' : 'ok' ?>"><?= htmlspecialchars($tipMsg) ?></div>
    <?php endif; ?>

  <!-- Utilisateur -->
  <section class="card user-admin" id="admin-utilisateur">
    <h2>Utilisateur</h2>
    <p>Recherche et gestion des comptes utilisateurs.</p>

    <form method="get" style="display:flex; gap:8px; align-items:center; margin-bottom:12px;">
      <input type="text" name="q" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>" placeholder="Rechercher par pseudo, email, prénom, nom" style="flex:1; padding:10px 12px; border:1px solid var(--orange2); border-radius:10px;">
      <button class="btn btn--primary" type="submit">Rechercher</button>
    </form>

    <?php if (empty($users)): ?>
      <p>Aucun utilisateur trouvé.</p>
    <?php else: ?>
      <div class="user-table" style="overflow:auto;">
        <table style="width:100%; border-collapse:collapse;">
          <thead>
            <tr style="border-bottom:1px solid var(--orange2);">
              <th style="text-align:left; padding:8px;">ID</th>
              <th style="text-align:left; padding:8px;">Pseudo</th>
              <th style="text-align:left; padding:8px;">Email</th>
              <th style="text-align:left; padding:8px;">Prénom</th>
              <th style="text-align:left; padding:8px;">Nom</th>
              <th style="text-align:left; padding:8px;">Rôle</th>
              <th style="text-align:left; padding:8px;">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($users as $u): ?>
            <tr style="border-bottom:1px solid var(--orange2);">
              <td style="padding:8px;"><?= (int)$u['id'] ?></td>
              <td style="padding:8px;">
                <form method="post" style="display:flex; gap:6px; align-items:center;">
                  <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
                  <input type="text" name="pseudo" value="<?= htmlspecialchars($u['pseudo']) ?>" style="padding:8px 10px; border:1px solid var(--orange2); border-radius:6px;">
                  <button class="btn" name="user_action" value="update_pseudo" type="submit">Modifier</button>
                </form>
              </td>
              <td style="padding:8px;"><?= htmlspecialchars($u['email']) ?></td>
              <td style="padding:8px;"><?= htmlspecialchars($u['prenom']) ?></td>
              <td style="padding:8px;"><?= htmlspecialchars($u['nom']) ?></td>
              <td style="padding:8px;">
                <form method="post" style="display:flex; gap:6px; align-items:center;">
                  <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
                  <select name="role" style="padding:8px 10px; border:1px solid var(--orange2); border-radius:6px;">
                    <?php $roles = ['membre' => 'Membre', 'admin' => 'Admin']; foreach ($roles as $val=>$label): ?>
                      <option value="<?= $val ?>" <?= ($u['role'] === $val) ? 'selected' : '' ?>><?= $label ?></option>
                    <?php endforeach; ?>
                  </select>
                  <button class="btn" name="user_action" value="update_role" type="submit">Changer</button>
                </form>
              </td>
              <td style="padding:8px;">
                <form method="post" onsubmit="return confirm('Supprimer définitivement cet utilisateur ?');">
                  <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
                  <button class="btn" name="user_action" value="delete_user" type="submit">Supprimer</button>
                </form>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>

  <!-- Approbation Jeu — Carrousel -->
  <section class="card game-approval" id="admin-approbation" style="margin-top: 24px;">
    <h2>Approbation Jeu</h2>
    <p class="subtitle">Clique sur une vignette pour approuver, refuser ou modifier.</p>
    <?php if (empty($games)): ?>
      <p>Aucune fiche pour le moment.</p>
    <?php else: ?>
      <div class="game-carousel" id="gameApprovalCarousel" tabindex="0">
        <button class="game-arrow left" type="button" aria-label="Précédent">‹</button>
        <div class="game-track" id="gameApprovalTrack">
          <?php foreach ($games as $g): ?>
            <article class="game-card" tabindex="0"
                     data-id="<?= (int)$g['id'] ?>"
                     data-titre="<?= htmlspecialchars($g['titre']) ?>"
                     data-date_sortie="<?= htmlspecialchars($g['date_sortie'] ?? '') ?>"
                     data-image_url="<?= htmlspecialchars($g['image_url'] ?? '') ?>"
                     data-note_moyenne="<?= htmlspecialchars($g['note_moyenne'] ?? '') ?>"
                     data-categorie="<?= htmlspecialchars($g['categorie'] ?? '') ?>"
                     data-description="<?= htmlspecialchars($g['description'] ?? '') ?>"
                     data-plateformes="<?= htmlspecialchars($g['plateformes'] ?? '') ?>"
                     data-developpeur="<?= htmlspecialchars($g['developpeur'] ?? '') ?>"
                     data-editeur="<?= htmlspecialchars($g['editeur'] ?? '') ?>"
                     data-statut="<?= htmlspecialchars($g['statut'] ?? 'pending') ?>">
            <?php
              $thumb = $g['image_url'] ?? '';
              if ($thumb === '' || $thumb === null) {
                  $thumb = '../assets/default-actu.png';
              } elseif (!preg_match('~^https?://~', $thumb) && !str_starts_with($thumb, '/')) {
                  $thumb = '../' . ltrim($thumb, '/');
              } elseif (str_starts_with($thumb, '/')) {
                  $thumb = '..' . $thumb; // pointer vers la racine du site depuis /administration
              }
            ?>
            <img class="game-thumb" src="<?= htmlspecialchars($thumb) ?>" alt="Miniature du jeu">
              <?php
                $status = $g['statut'] ?? 'pending';
                $icon = '⏳';
                $title = 'En attente';
                if ($status === 'approved') { $icon = '✅'; $title = 'Validé'; }
                elseif ($status === 'rejected') { $icon = '❌'; $title = 'Rejeté'; }
              ?>
              <div class="status-badges">
                <span class="status-badge active" title="<?= $title ?>"><?= $icon ?></span>
              </div>
              <div class="game-title"><?= htmlspecialchars($g['titre']) ?></div>
            </article>
          <?php endforeach; ?>
      </div>
      <button class="game-arrow right" type="button" aria-label="Suivant">›</button>
      </div>
      <?php if (count($games) > 4): ?>
        <div class="game-progress"><div class="game-progress-bar" id="gameApprovalProgress"></div></div>
      <?php endif; ?>
    <?php endif; ?>
  </section>

  <!-- Approbation Astuces — Carrousel -->
  <section class="card tip-approval" id="admin-approbation-astuces" style="margin-top: 24px;">
    <h2>Approbation Astuces</h2>
    <p class="subtitle">Clique sur une vignette pour approuver, refuser ou modifier.</p>
    <?php if (empty($tips)): ?>
      <p>Aucune astuce pour le moment.</p>
    <?php else: ?>
      <div class="game-carousel" id="tipApprovalCarousel" tabindex="0">
        <button class="game-arrow left" type="button" aria-label="Précédent">‹</button>
        <div class="game-track" id="tipApprovalTrack">
          <?php foreach ($tips as $t): ?>
            <article class="game-card" tabindex="0"
                     data-id="<?= (int)$t['id'] ?>"
                     data-titre="<?= htmlspecialchars($t['titre']) ?>"
                     data-image_url="<?= htmlspecialchars($t['image_url'] ?? '') ?>"
                     data-categorie="<?= htmlspecialchars($t['categorie'] ?? '') ?>"
                     data-description="<?= htmlspecialchars($t['description'] ?? '') ?>"
                     data-jeu_titre="<?= htmlspecialchars($t['jeu_titre'] ?? '') ?>"
                     data-statut="<?= htmlspecialchars($t['statut'] ?? 'draft') ?>">
                  <?php
                    $thumb = $t['image_url'] ?? '';
                    if ($thumb === '' || $thumb === null) {
                        $thumb = '../assets/default-astuces.jpg';
                    } elseif (!preg_match('~^https?://~', $thumb) && !str_starts_with($thumb, '/')) {
                        $thumb = '../' . ltrim($thumb, '/');
                    } elseif (str_starts_with($thumb, '/')) {
                        $thumb = '..' . $thumb;
                    }
                  ?>
                  <img class="game-thumb" src="<?= htmlspecialchars($thumb) ?>" alt="Miniature de l\'astuce">
              <?php
                $status = $t['statut'] ?? 'draft';
                $icon = '⏳';
                $title = 'En attente';
                if ($status === 'approved') { $icon = '✅'; $title = 'Validé'; }
                elseif ($status === 'rejected') { $icon = '❌'; $title = 'Rejeté'; }
              ?>
              <div class="status-badges">
                <span class="status-badge active" title="<?= $title ?>"><?= $icon ?></span>
              </div>
              <div class="game-title"><?= htmlspecialchars($t['titre']) ?></div>
            </article>
          <?php endforeach; ?>
      </div>
      <button class="game-arrow right" type="button" aria-label="Suivant">›</button>
      </div>
      <?php if (count($tips) > 4): ?>
        <div class="game-progress"><div class="game-progress-bar" id="tipApprovalProgress"></div></div>
      <?php endif; ?>
    <?php endif; ?>
  </section>

  <section class="card banner-admin" id="admin-banniere">
    <h2>Bannière d’accueil</h2>
    <p>Définis l’image de bannière affichée sur la page d’accueil.</p>

    <form method="post" class="banner-form" id="bannerForm">
      <label for="banner_home_url">Lien de l’image (URL ou chemin relatif)</label>
      <input type="text" id="banner_home_url" name="banner_home_url"
            placeholder="https://cdn.exemple.com/hero.jpg ou /assets/hero.jpg"
            value="<?= htmlspecialchars($curUrl) ?>" required>

      <div class="preview-toggle">
        <label class="chk">
          <input type="checkbox" name="preview_enabled" id="preview_enabled" <?= $curPrev ? 'checked' : '' ?>>
          Activer la prévisualisation (optionnel)
        </label>
      </div>

      <div class="crop-controls" id="cropControls" style="display: <?= $curPrev ? 'grid' : 'none' ?>;">
        <div class="grid2">
          <label>Position X (%)<input type="range" name="pos_x" id="pos_x" min="0" max="100" value="<?= (int)$curPosX ?>"></label>
          <label>Position Y (%)<input type="range" name="pos_y" id="pos_y" min="0" max="100" value="<?= (int)$curPosY ?>"></label>
        </div>
        <label>Zoom (%)<input type="range" name="zoom" id="zoom" min="50" max="300" value="<?= (int)$curZoom ?>"></label>
      </div>

      <div class="banner-actions">
        <button type="submit" class="btn btn--primary">Changer l’image / bannière</button>
      </div>
    </form>

    <!-- Prévisualisation (même rendu que l’accueil) -->
    <div class="banner-preview" id="bannerPreview" style="display: <?= $curPrev ? 'block' : 'none' ?>;">
      <h3>Aperçu actuel</h3>
      <div class="banner-viewport">
        <img id="previewImg"
            src="<?= htmlspecialchars($curUrl ?: '') ?>"
            alt="Aperçu bannière"
            class="banner__img"
            style="--pos-x: <?= (int)$curPosX ?>%; --pos-y: <?= (int)$curPosY ?>%; --zoom: <?= (int)$curZoom ?>%;">
      </div>
    </div>
  </section>

  <!-- En ce moment -->
  <section class="card moment-admin" id="admin-moment">
    <h2>En ce moment</h2>
    <p>Sélectionne jusqu’à 10 jeux à afficher sur la page d’accueil (avec recherche).</p>

    <?php
      $momentsFile = __DIR__ . '/../config/moments.json';
      $momentsData = file_exists($momentsFile) ? json_decode(file_get_contents($momentsFile), true) : ['game_ids' => []];
      $selectedMoments = array_map('intval', $momentsData['game_ids'] ?? []);

      if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['moment_action']) && $_POST['moment_action'] === 'save') {
        $ids = array_map('intval', $_POST['moment_ids'] ?? []);
        $ids = array_values(array_unique($ids));
        $ids = array_slice($ids, 0, 10);
        $payload = [ 'game_ids' => $ids, 'updated_at' => date('c') ];
        file_put_contents($momentsFile, json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        $selectedMoments = $ids;
        echo '<div class="alert ok">Configuration "En ce moment" enregistrée ✅</div>';
      }

      // Recherche jeux
      $mq = trim($_GET['mq'] ?? '');
      $momentGames = [];
      try {
        if ($mq !== '') {
          $like = '%' . $mq . '%';
          $stmt = $pdo->prepare("SELECT id, titre, image_url, categorie FROM jeux WHERE titre LIKE :q OR categorie LIKE :q ORDER BY created_at DESC LIMIT 100");
          $stmt->execute(['q' => $like]);
          $momentGames = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } else {
          $stmt = $pdo->query("SELECT id, titre, image_url, categorie FROM jeux ORDER BY created_at DESC LIMIT 50");
          $momentGames = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
      } catch (PDOException $e) { error_log('admin moment games error: ' . $e->getMessage()); }
    ?>

    <form method="get" style="display:flex; gap:8px; align-items:center; margin-bottom:12px;">
      <input type="text" name="mq" value="<?= htmlspecialchars($_GET['mq'] ?? '') ?>" placeholder="Rechercher par titre ou catégorie" style="flex:1; padding:10px 12px; border:1px solid var(--orange2); border-radius:10px;">
      <button class="btn btn--primary" type="submit">Filtrer</button>
    </form>

    <form method="post" id="momentForm">
      <div style="display:grid; grid-template-columns: repeat(2, 1fr); gap:12px;">
        <?php foreach ($momentGames as $g): $gid = (int)$g['id']; ?>
          <label style="display:flex; align-items:center; gap:8px; border:1px solid var(--orange2); border-radius:8px; padding:8px;">
            <input type="checkbox" name="moment_ids[]" value="<?= $gid ?>" <?= in_array($gid, $selectedMoments, true) ? 'checked' : '' ?>>
                  <?php
                    $thumb = $g['image_url'] ?? '';
                    if ($thumb === '' || $thumb === null) {
                        $thumb = '../assets/default-actu.png';
                    } elseif (!preg_match('~^https?://~', $thumb) && !str_starts_with($thumb, '/')) {
                        $thumb = '../' . ltrim($thumb, '/');
                    } elseif (str_starts_with($thumb, '/')) {
                        $thumb = '..' . $thumb;
                    }
                  ?>
                  <img src="<?= htmlspecialchars($thumb) ?>" alt="" style="width:40px; height:40px; object-fit:cover; border-radius:6px;">
            <span style="font-weight:600; color:var(--bleu)"><?= htmlspecialchars($g['titre']) ?></span>
            <span style="margin-left:auto; color:var(--muted)"><?= htmlspecialchars($g['categorie'] ?? '') ?></span>
          </label>
        <?php endforeach; ?>
      </div>
      <div class="banner-actions" style="margin-top:12px; display:flex; justify-content:flex-end; gap:8px;">
        <small style="color:var(--muted)">Maximum 10 jeux.</small>
        <button type="submit" class="btn btn--primary" name="moment_action" value="save">Enregistrer la sélection</button>
      </div>
    </form>

    <script>
      (function(){
        const form = document.getElementById('momentForm');
        if (!form) return;
        const boxes = Array.from(form.querySelectorAll('input[type="checkbox"]'));
        function enforceLimit(){
          const checked = boxes.filter(b => b.checked);
          if (checked.length > 10) {
            const last = checked.pop();
            last.checked = false;
            alert('Vous ne pouvez sélectionner que 10 jeux maximum.');
          }
        }
        boxes.forEach(b => b.addEventListener('change', enforceLimit));
      })();
    </script>
  </section>

  <!-- Actualités -->
  <section class="card actualites-admin" id="admin-actualites">
    <h2>Actualités</h2>
    <p>Configure jusqu’à 3 actualités (image, cadrage, titre, descriptif).</p>

    <?php
      $actuFile = __DIR__ . '/../config/actu.json';
      $actuData = file_exists($actuFile) ? json_decode(file_get_contents($actuFile), true) : ['actus' => []];
      $actus = $actuData['actus'] ?? [];
      if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['actu_action']) && $_POST['actu_action'] === 'save') {
        $incoming = $_POST['actus'] ?? [];
        $clean = [];
        foreach ($incoming as $item) {
          $clean[] = [
            'image_url' => trim($item['image_url'] ?? ''),
            'pos_x' => max(0, min(100, (int)($item['pos_x'] ?? 50))),
            'pos_y' => max(0, min(100, (int)($item['pos_y'] ?? 50))),
            'zoom'  => max(50, min(300, (int)($item['zoom']  ?? 100))),
            'title' => trim($item['title'] ?? ''),
            'excerpt' => trim($item['excerpt'] ?? ''),
          ];
        }
        $clean = array_slice($clean, 0, 3);
        file_put_contents($actuFile, json_encode(['actus' => $clean, 'updated_at' => date('c')], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        $actus = $clean;
        echo '<div class="alert ok">Actualités enregistrées ✅</div>';
      }
    ?>

    <form method="post">
      <div class="grid3" style="display:grid; grid-template-columns: repeat(3, 1fr); gap:12px;">
        <?php for ($i=0; $i<3; $i++): $cur = $actus[$i] ?? []; ?>
          <div class="card" style="margin:0;">
            <label>Image URL
              <input type="text" name="actus[<?= $i ?>][image_url]" value="<?= htmlspecialchars($cur['image_url'] ?? '') ?>" style="width:90%; padding:10px 12px; border:1px solid var(--orange2); border-radius:10px;">
            </label>
            <div class="grid3" style="display:grid; grid-template-columns: repeat(3, 1fr); gap:8px; margin-top:8px;">
              <label>X (%)<input type="number" min="0" max="100" name="actus[<?= $i ?>][pos_x]" value="<?= (int)($cur['pos_x'] ?? 50) ?>" style="width:90%; padding:8px 10px; border:1px solid var(--orange2); border-radius:8px;"></label>
              <label>Y (%)<input type="number" min="0" max="100" name="actus[<?= $i ?>][pos_y]" value="<?= (int)($cur['pos_y'] ?? 50) ?>" style="width:90%; padding:8px 10px; border:1px solid var(--orange2); border-radius:8px;"></label>
              <label>Zoom (%)<input type="number" min="50" max="300" name="actus[<?= $i ?>][zoom]" value="<?= (int)($cur['zoom'] ?? 100) ?>" style="width:90%; padding:8px 10px; border:1px solid var(--orange2); border-radius:8px;"></label>
            </div>
            <label style="display:block; margin-top:8px;">Titre
              <input type="text" name="actus[<?= $i ?>][title]" value="<?= htmlspecialchars($cur['title'] ?? '') ?>" style="width:90%; padding:10px 12px; border:1px solid var(--orange2); border-radius:10px;">
            </label>
            <label style="display:block; margin-top:8px;">Descriptif
              <textarea name="actus[<?= $i ?>][excerpt]" rows="3" style="width:90%; padding:10px 12px; border:1px solid var(--orange2); border-radius:10px;"><?= htmlspecialchars($cur['excerpt'] ?? '') ?></textarea>
            </label>
          </div>
        <?php endfor; ?>
      </div>
      <div class="banner-actions" style="margin-top:12px; display:flex; justify-content:flex-end; gap:8px;">
        <button type="submit" class="btn btn--primary" name="actu_action" value="save">Enregistrer les actualités</button>
      </div>
    </form>
  </section>

  <!-- Top 10 jeu -->
  <section class="card top10-admin" id="admin-top10">
    <h2>Top 10 jeu</h2>
    <p>Sélectionne jusqu’à 10 jeux pour le carrousel « Top 10 » sur l’accueil.</p>

    <?php
      $topFile = __DIR__ . '/../config/top10.json';
      $topData = file_exists($topFile) ? json_decode(file_get_contents($topFile), true) : ['game_ids' => []];
      $selectedTop = array_map('intval', $topData['game_ids'] ?? []);

      if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['top_action']) && $_POST['top_action'] === 'save') {
        $ids = array_map('intval', $_POST['top_ids'] ?? []);
        $ids = array_values(array_unique($ids));
        $ids = array_slice($ids, 0, 10);
        $payload = [ 'game_ids' => $ids, 'updated_at' => date('c') ];
        file_put_contents($topFile, json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        $selectedTop = $ids;
        echo '<div class="alert ok">Top 10 enregistré ✅</div>';
      }

      // Recherche jeux pour Top 10
      $tq = trim($_GET['tq'] ?? '');
      $topGames = [];
      try {
        if ($tq !== '') {
          $like = '%' . $tq . '%';
          $stmt = $pdo->prepare("SELECT id, titre, image_url, categorie FROM jeux WHERE titre LIKE :q OR categorie LIKE :q ORDER BY created_at DESC LIMIT 100");
          $stmt->execute(['q' => $like]);
          $topGames = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } else {
          $stmt = $pdo->query("SELECT id, titre, image_url, categorie FROM jeux ORDER BY created_at DESC LIMIT 50");
          $topGames = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
      } catch (PDOException $e) { error_log('admin top10 games error: ' . $e->getMessage()); }
    ?>

    <form method="get" style="display:flex; gap:8px; align-items:center; margin-bottom:12px;">
      <input type="text" name="tq" value="<?= htmlspecialchars($_GET['tq'] ?? '') ?>" placeholder="Rechercher pour le Top 10" style="flex:1; padding:10px 12px; border:1px solid var(--orange2); border-radius:10px;">
      <button class="btn btn--primary" type="submit">Filtrer</button>
    </form>

    <form method="post" id="topForm">
      <div style="display:grid; grid-template-columns: repeat(2, 1fr); gap:12px;">
        <?php foreach ($topGames as $g): $gid = (int)$g['id']; ?>
          <label style="display:flex; align-items:center; gap:8px; border:1px solid var(--orange2); border-radius:8px; padding:8px;">
            <input type="checkbox" name="top_ids[]" value="<?= $gid ?>" <?= in_array($gid, $selectedTop, true) ? 'checked' : '' ?>>
                  <?php
                    $thumb = $g['image_url'] ?? '';
                    if ($thumb === '' || $thumb === null) {
                        $thumb = '../assets/default-actu.png';
                    } elseif (!preg_match('~^https?://~', $thumb) && !str_starts_with($thumb, '/')) {
                        $thumb = '../' . ltrim($thumb, '/');
                    } elseif (str_starts_with($thumb, '/')) {
                        $thumb = '..' . $thumb;
                    }
                  ?>
                  <img src="<?= htmlspecialchars($thumb) ?>" alt="" style="width:40px; height:40px; object-fit:cover; border-radius:6px;">
            <span style="font-weight:600; color:var(--bleu)"><?= htmlspecialchars($g['titre']) ?></span>
            <span style="margin-left:auto; color:var(--muted)"><?= htmlspecialchars($g['categorie'] ?? '') ?></span>
          </label>
        <?php endforeach; ?>
      </div>
      <div class="banner-actions" style="margin-top:12px; display:flex; justify-content:flex-end; gap:8px;">
        <small style="color:var(--muted)">Maximum 10 jeux.</small>
        <button type="submit" class="btn btn--primary" name="top_action" value="save">Enregistrer le Top 10</button>
      </div>
    </form>

    <script>
      (function(){
        const form = document.getElementById('topForm');
        if (!form) return;
        const boxes = Array.from(form.querySelectorAll('input[type="checkbox"]'));
        function enforceLimit(){
          const checked = boxes.filter(b => b.checked);
          if (checked.length > 10) {
            const last = checked.pop();
            last.checked = false;
            alert('Vous ne pouvez sélectionner que 10 jeux maximum.');
          }
        }
        boxes.forEach(b => b.addEventListener('change', enforceLimit));
      })();
    </script>
  </section>

  <!-- Modal de gestion de fiche jeu -->
  <div id="gameModalOverlay" class="modal-overlay" style="display:none;"></div>
  <div id="gameModal" class="modal" style="display:none;" role="dialog" aria-modal="true" aria-labelledby="gameModalTitle">
    <div class="modal-header">
      <h3 id="gameModalTitle">Gérer la fiche jeu</h3>
      <button class="modal-close" id="closeGameModal" aria-label="Fermer">×</button>
    </div>
    <form method="post" id="gameModalForm">
      <input type="hidden" name="id" id="modal_game_id">
      <div class="modal-body">
        <div class="grid2">
          <label>Nom du jeu
            <input type="text" name="titre" id="modal_titre" required>
          </label>
          <label>Date de sortie
            <input type="date" name="date_sortie" id="modal_date_sortie">
          </label>
        </div>
        <div class="grid2">
          <label>Lien image
            <input type="text" name="image_url" id="modal_image_url">
          </label>
          <label>Note moyenne (0–10)
            <input type="number" name="note_moyenne" id="modal_note_moyenne" min="0" max="10" step="0.1">
          </label>
        </div>
        <div class="grid2">
          <label>Catégorie
            <input type="text" name="categorie" id="modal_categorie">
          </label>
          <label>Plateformes
            <input type="text" name="plateformes" id="modal_plateformes">
          </label>
        </div>
        <div class="grid2">
          <label>Développeur
            <input type="text" name="developpeur" id="modal_developpeur">
          </label>
          <label>Éditeur
            <input type="text" name="editeur" id="modal_editeur">
          </label>
        </div>
        <label>Description
          <textarea name="description" id="modal_description" rows="3"></textarea>
        </label>
      </div>
      <div class="modal-actions">
        <button type="submit" class="btn btn--primary" name="game_action" value="update">Enregistrer les modifications</button>
        <button type="submit" class="btn" name="game_action" value="approve">Approuver</button>
        <button type="submit" class="btn" name="game_action" value="delete">Refuser et supprimer</button>
      </div>
    </form>
  </div>

  <!-- Modal de gestion d\'astuce -->
  <div id="tipModalOverlay" class="modal-overlay" style="display:none;"></div>
  <div id="tipModal" class="modal" style="display:none;" role="dialog" aria-modal="true" aria-labelledby="tipModalTitle">
    <div class="modal-header">
      <h3 id="tipModalTitle">Gérer la fiche astuce</h3>
      <button class="modal-close" id="closeTipModal" aria-label="Fermer">×</button>
    </div>
    <form method="post" id="tipModalForm">
      <input type="hidden" name="id" id="tip_modal_id">
      <div class="modal-body">
        <div class="grid2">
          <label>Titre de l\'astuce
            <input type="text" name="titre" id="tip_modal_titre" required>
          </label>
          <label>Jeu (lecture seule)
            <input type="text" id="tip_modal_jeu" disabled>
          </label>
        </div>
        <div class="grid2">
          <label>Lien image
            <input type="text" name="image_url" id="tip_modal_image_url">
          </label>
          <label>Catégorie
            <input type="text" name="categorie" id="tip_modal_categorie">
          </label>
        </div>
        <label>Description
          <textarea name="description" id="tip_modal_description" rows="3"></textarea>
        </label>
      </div>
      <div class="modal-actions">
        <button type="submit" class="btn btn--primary" name="tip_action" value="update">Enregistrer les modifications</button>
        <button type="submit" class="btn" name="tip_action" value="approve">Approuver</button>
        <button type="submit" class="btn" name="tip_action" value="delete">Refuser et supprimer</button>
      </div>
    </form>
  </div>

  <script type="text/javascript" src="../js/user-menu.js" defer></script>
  <script type="text/javascript" src="banner_live_preview.js"></script>
  <script type="text/javascript" src="game_approval.js" defer></script>
  <script type="text/javascript" src="tip_approval.js" defer></script>
  <script type="text/javascript" src="admin_shortcuts.js" defer></script>

  </main>

  <!-- Bouton flottant de raccourcis (milieu gauche) -->
  <button id="shortcutToggle" class="shortcut-toggle" aria-label="Menu de raccourcis" title="Menu de raccourcis">☰</button>
  <nav id="shortcutPanel" class="shortcut-panel" aria-label="Raccourcis Administration">
    <a href="#admin-utilisateur" class="shortcut-link">Utilisateur</a>
    <a href="#admin-approbation" class="shortcut-link">Approbation Jeu</a>
    <a href="#admin-approbation-astuces" class="shortcut-link">Approbation Astuces</a>
    <a href="#admin-banniere" class="shortcut-link">Bannière d'accueil</a>
    <a href="#admin-moment" class="shortcut-link">En ce moment</a>
    <a href="#admin-actualites" class="shortcut-link">Actualités</a>
    <a href="#admin-top10" class="shortcut-link">Top 10 jeu</a>
  </nav>

  <!-- Bouton flottant haut de page (bas droite) -->
  <button id="scrollTopBtn" class="scroll-top-btn" aria-label="Remonter en haut" title="Retour en haut">↑</button>

<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
