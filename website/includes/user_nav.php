<?php
// includes/user_nav.php
// Script pour gérer l'affichage dynamique de la navigation utilisateur

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/auth.php';

/**
 * Génère le HTML pour la navigation utilisateur
 * @return string HTML de la navigation
 */
function getUserNavigation(): string {
    if (!is_logged_in()) {
        // Utilisateur non connecté - afficher le bouton Connexion
        $requestUri = $_SERVER['REQUEST_URI'] ?? '';
        $isAuthPage = strpos($requestUri, '/authentification/') !== false;
        $activeClass = $isAuthPage ? ' is-active' : '';
        return '
        <div class="nav_authentification">
            <a class="btn btn--primary' . $activeClass . '" href="' . getAuthPath() . 'authentification/login.php">
                <img src="' . getAssetsPath() . 'assets/icon-profile.png" alt="" class="icon-profile">
                CONNEXION
            </a>
        </div>';
    } else {
        // Utilisateur connecté - afficher le menu utilisateur
        $userInfo = getUserInfo();
        $pseudo = truncateString($userInfo['pseudo'] ?? $userInfo['prenom'] ?? 'Utilisateur', 15);
        $role = $userInfo['role'] ?? 'membre';
        
        return '
        <div class="nav_authentification">
            <div class="user-menu">
                <button class="btn btn--primary user-button" id="userMenuToggle">
                    <img src="' . getAssetsPath() . 'assets/icon-profile.png" alt="" class="icon-profile">
                    ' . htmlspecialchars($pseudo) . '
                    <span class="dropdown-arrow">▼</span>
                </button>
                <div class="user-dropdown" id="userDropdown">
                    <div class="dropdown-item role-display">
                        <strong>Rôle:</strong> ' . ucfirst(htmlspecialchars($role)) . '
                    </div>
                    <a href="' . getAuthPath() . 'profile.php" class="dropdown-item">
                        <img src="' . getAssetsPath() . 'assets/icon-user.svg" alt="" class="dropdown-icon">
                        Profil
                    </a>
                    <a href="' . getAuthPath() . 'publication.php" class="dropdown-item">
                        <img src="' . getAssetsPath() . 'assets/icon-publication.svg" alt="" class="dropdown-icon">
                        Publication
                    </a>
                    <a href="' . getAuthPath() . 'bdd/logout_action.php" class="dropdown-item logout">
                        <img src="' . getAssetsPath() . 'assets/icon-logout.svg" alt="" class="dropdown-icon">
                        Déconnexion
                    </a>
                </div>
            </div>
        </div>';
    }
}

/**
 * Récupère les informations de l'utilisateur connecté
 * @return array Informations utilisateur
 */
function getUserInfo(): array {
    if (!is_logged_in()) {
        return [];
    }
    
    // Si on a déjà les infos en session, les utiliser
    if (!empty($_SESSION['user_pseudo'])) {
        return [
            'id' => $_SESSION['user_id'],
            'pseudo' => $_SESSION['user_pseudo'],
            'prenom' => $_SESSION['user_prenom'] ?? '',
            'nom' => $_SESSION['user_nom'] ?? '',
            'role' => $_SESSION['role'] ?? 'membre'
        ];
    }
    
    // Sinon, récupérer depuis la base de données
    try {
        require_once __DIR__ . '/../bdd/bdd.php';
        
        $stmt = $pdo->prepare("SELECT id, pseudo, prenom, nom, role FROM utilisateurs WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $_SESSION['user_id']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user) {
            // Mettre à jour la session avec les nouvelles infos
            $_SESSION['user_pseudo'] = $user['pseudo'];
            $_SESSION['user_prenom'] = $user['prenom'];
            $_SESSION['user_nom'] = $user['nom'];
            $_SESSION['role'] = $user['role'];
            
            return $user;
        }
    } catch (PDOException $e) {
        error_log("Erreur getUserInfo: " . $e->getMessage());
    }
    
    return [
        'id' => $_SESSION['user_id'],
        'prenom' => $_SESSION['user_nom'] ?? 'Utilisateur',
        'role' => $_SESSION['role'] ?? 'membre'
    ];
}

/**
 * Tronque une chaîne à la longueur spécifiée
 * @param string $str Chaîne à tronquer
 * @param int $length Longueur maximale
 * @return string Chaîne tronquée
 */
function truncateString(string $str, int $length): string {
    if (strlen($str) <= $length) {
        return $str;
    }
    return substr($str, 0, $length - 3) . '...';
}

/**
 * Détermine le chemin relatif vers le dossier auth selon la position actuelle
 * @return string Chemin relatif
 */
function getAuthPath(): string {
    $currentPath = $_SERVER['REQUEST_URI'] ?? '';
    
    // Si on est dans un sous-dossier, on remonte d'un niveau vers la racine
    // Inclut : actu, bonsplans, administration, jeux, astuces, authentification
    if (preg_match('/\/(actu|bonsplans|administration|jeux|astuces|authentification)\//', $currentPath)) {
        return '../';
    }
    
    // À la racine du site, pas de préfixe
    return '';
}

/**
 * Détermine le chemin relatif vers le dossier assets selon la position actuelle
 * @return string Chemin relatif
 */
function getAssetsPath(): string {
    $currentPath = $_SERVER['REQUEST_URI'] ?? '';
    
    // Si on est dans un sous-dossier
    if (preg_match('/\/(actu|bonsplans|administration|jeux|astuces|authentification)\//', $currentPath)) {
        return '../';
    }
    
    // Si on est à la racine
    return '';
}
?>