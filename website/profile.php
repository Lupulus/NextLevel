<?php
// profile.php
session_start();
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/user_nav.php';

// Vérifier que l'utilisateur est connecté
require_login();

$error = '';
$success = '';
$user = null;

// Récupérer les informations utilisateur
try {
    require_once __DIR__ . '/bdd/bdd.php';
    
    $stmt = $pdo->prepare("SELECT id, email, prenom, nom, pseudo, role, date_inscription FROM utilisateurs WHERE id = :id LIMIT 1");
    $stmt->execute(['id' => $_SESSION['user_id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        header('Location: authentification/login.php');
        exit;
    }
} catch (PDOException $e) {
    $error = "Erreur lors de la récupération des informations.";
    error_log("Erreur profile.php: " . $e->getMessage());
}

// Traitement du formulaire de mise à jour
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user) {
    $prenom = trim($_POST['prenom'] ?? '');
    $nom = trim($_POST['nom'] ?? '');
    $pseudo = trim($_POST['pseudo'] ?? '');
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $currentPassword = $_POST['current_password'] ?? '';
    
    $errors = [];
    
    // Validations
    if (strlen($prenom) < 2) $errors[] = "Le prénom doit contenir au moins 2 caractères.";
    if (strlen($nom) < 2) $errors[] = "Le nom doit contenir au moins 2 caractères.";
    if (strlen($pseudo) < 3) $errors[] = "Le pseudo doit contenir au moins 3 caractères.";
    
    // Si changement de mot de passe
    if (!empty($newPassword)) {
        if (strlen($newPassword) < 6) $errors[] = "Le nouveau mot de passe doit contenir au moins 6 caractères.";
        if ($newPassword !== $confirmPassword) $errors[] = "Les mots de passe ne correspondent pas.";
        if (empty($currentPassword)) $errors[] = "Veuillez saisir votre mot de passe actuel.";
    }
    
    if (empty($errors)) {
        try {
            // Vérifier le mot de passe actuel si nécessaire
            if (!empty($newPassword)) {
                $stmt = $pdo->prepare("SELECT mot_de_passe FROM utilisateurs WHERE id = :id LIMIT 1");
                $stmt->execute(['id' => $_SESSION['user_id']]);
                $currentUser = $stmt->fetch();
                
                if (!$currentUser || !password_verify($currentPassword, $currentUser['mot_de_passe'])) {
                    $errors[] = "Mot de passe actuel incorrect.";
                }
            }
            
            // Vérifier l'unicité du pseudo
            $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE pseudo = :pseudo AND id != :id LIMIT 1");
            $stmt->execute(['pseudo' => $pseudo, 'id' => $_SESSION['user_id']]);
            if ($stmt->rowCount() > 0) {
                $errors[] = "Ce pseudo est déjà utilisé.";
            }
            
            if (empty($errors)) {
                // Mise à jour des informations
                if (!empty($newPassword)) {
                    $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
                    $stmt = $pdo->prepare("UPDATE utilisateurs SET prenom = :prenom, nom = :nom, pseudo = :pseudo, mot_de_passe = :password WHERE id = :id");
                    $stmt->execute([
                        'prenom' => $prenom,
                        'nom' => $nom,
                        'pseudo' => $pseudo,
                        'password' => $hashedPassword,
                        'id' => $_SESSION['user_id']
                    ]);
                } else {
                    $stmt = $pdo->prepare("UPDATE utilisateurs SET prenom = :prenom, nom = :nom, pseudo = :pseudo WHERE id = :id");
                    $stmt->execute([
                        'prenom' => $prenom,
                        'nom' => $nom,
                        'pseudo' => $pseudo,
                        'id' => $_SESSION['user_id']
                    ]);
                }
                
                // Mettre à jour la session
                $_SESSION['user_prenom'] = $prenom;
                $_SESSION['user_nom'] = $nom;
                $_SESSION['user_pseudo'] = $pseudo;
                
                // Recharger les données utilisateur
                $user['prenom'] = $prenom;
                $user['nom'] = $nom;
                $user['pseudo'] = $pseudo;
                
                $success = "Profil mis à jour avec succès !";
            }
        } catch (PDOException $e) {
            $errors[] = "Erreur lors de la mise à jour.";
            error_log("Erreur update profile: " . $e->getMessage());
        }
    }
    
    if (!empty($errors)) {
        $error = implode('<br>', $errors);
    }
}

// Détection du chemin courant pour la navigation
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
$isAccueil = $path === '/' || basename($path) === 'index.php';
$isJeux = str_contains($path, '/jeux/');
$isActu = str_contains($path, '/actu/');
$isAstuces = str_contains($path, '/astuces/');
$isAuth = str_contains($path, '/authentification/');

function activeClass(bool $isActive): string { return $isActive ? ' is-active' : ''; }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil — NextLevel</title>
    <link rel="stylesheet" href="css/styles-profile.css">
    <script src="js/user-menu.js" defer></script>
</head>
<body>
    <!-- Navigation -->
    <header class="nav">
        <div class="nav_global container">
            <a class="brand" href="index.php" aria-label="Retour à l'accueil">
                <img src="assets/logo1.png" alt="NextLevel Logo" class="brand__img">
            </a>

            <nav class="nav_tabs" aria-label="Navigation principale">
                <a class="btn btn--tab<?= activeClass($isAccueil); ?>" href="index.php">ACCUEIL</a>
                <a class="btn btn--tab<?= activeClass($isJeux); ?>" href="jeux/jeux.php">JEUX</a>
                <a class="btn btn--tab<?= activeClass($isActu); ?>" href="actu/actu.php">ACTU GAMING</a>
                <a class="btn btn--tab<?= activeClass($isAstuces); ?>" href="astuces/astuces.php">ASTUCES</a>
                <?php if (is_admin()): ?>
                    <a class="btn btn--tab<?= activeClass(basename($path) === 'administration.php'); ?>" href="administration/administration.php">ADMINISTRATION</a>
                <?php endif; ?>
            </nav>

            <?= getUserNavigation() ?>
        </div>
    </header>

    <!-- Contenu principal -->
    <main class="container content">
        <div class="profile-header">
            <h1>Mon Profil</h1>
            <p class="profile-subtitle">Gérez vos informations personnelles</p>
        </div>

        <?php if ($error): ?>
            <div class="alert error">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert success">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <?php if ($user): ?>
            <div class="profile-content">
                <!-- Informations du compte -->
                <div class="profile-card info-card">
                    <h2>Informations du compte</h2>
                    <div class="info-grid">
                        <div class="info-item">
                            <label>Adresse e-mail</label>
                            <span><?= htmlspecialchars($user['email']) ?></span>
                        </div>
                        <div class="info-item">
                            <label>Rôle</label>
                            <span class="role-badge <?= $user['role'] ?>"><?= ucfirst(htmlspecialchars($user['role'])) ?></span>
                        </div>
                        <div class="info-item">
                            <label>Membre depuis</label>
                            <span><?= date('d/m/Y', strtotime($user['date_inscription'])) ?></span>
                        </div>
                    </div>
                </div>

                <!-- Formulaire de modification -->
                <div class="profile-card form-card">
                    <h2>Modifier mes informations</h2>
                    <form method="post" class="profile-form">
                        <div class="form-group">
                            <label for="prenom">Prénom</label>
                            <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($user['prenom']) ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="nom">Nom</label>
                            <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($user['nom']) ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="pseudo">Pseudo</label>
                            <input type="text" id="pseudo" name="pseudo" value="<?= htmlspecialchars($user['pseudo']) ?>" required>
                        </div>

                        <div class="form-divider">
                            <h3>Changer le mot de passe (optionnel)</h3>
                        </div>

                        <div class="form-group">
                            <label for="current_password">Mot de passe actuel</label>
                            <input type="password" id="current_password" name="current_password" placeholder="Laissez vide si pas de changement">
                        </div>

                        <div class="form-group">
                            <label for="new_password">Nouveau mot de passe</label>
                            <input type="password" id="new_password" name="new_password" placeholder="Laissez vide si pas de changement">
                        </div>

                        <div class="form-group">
                            <label for="confirm_password">Confirmer le nouveau mot de passe</label>
                            <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirmez le nouveau mot de passe">
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn--primary">Mettre à jour</button>
                            <a href="index.php" class="btn btn--secondary">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </main>

    <footer class="footer">
        <div class="container">
            <small>© <?= date('Y'); ?> NextLevel. Tous droits réservés.</small>
        </div>
    </footer>
</body>
</html>