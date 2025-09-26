<?php
// publication.php
session_start();
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/user_nav.php';

// Vérifier que l'utilisateur est connecté
require_login();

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
    <title>Publications — NextLevel</title>
    <link rel="stylesheet" href="css/styles-publication.css">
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
        <div class="publication-header">
            <h1>Publications</h1>
            <p class="publication-subtitle">Gérez vos contenus et publications</p>
        </div>

        <div class="publication-content">
            <!-- Section principale -->
            <div class="publication-card main-card">
                <div class="card-header">
                    <h2>Mes Publications</h2>
                    <button class="btn btn--primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                        Nouvelle publication
                    </button>
                </div>
                
                <div class="publications-list">
                    <div class="empty-state">
                        <div class="empty-icon">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/>
                                <polyline points="14,2 14,8 20,8"/>
                                <line x1="16" y1="13" x2="8" y2="13"/>
                                <line x1="16" y1="17" x2="8" y2="17"/>
                                <polyline points="10,9 9,9 8,9"/>
                            </svg>
                        </div>
                        <h3>Aucune publication</h3>
                        <p>Vous n'avez pas encore créé de publication. Commencez par créer votre première publication !</p>
                        <button class="btn btn--secondary">Créer ma première publication</button>
                    </div>
                </div>
            </div>

            <!-- Sidebar avec statistiques -->
            <div class="publication-sidebar">
                <div class="publication-card stats-card">
                    <h3>Statistiques</h3>
                    <div class="stats-grid">
                        <div class="stat-item">
                            <span class="stat-number">0</span>
                            <span class="stat-label">Publications</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">0</span>
                            <span class="stat-label">Vues</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">0</span>
                            <span class="stat-label">Commentaires</span>
                        </div>
                    </div>
                </div>

                <div class="publication-card actions-card">
                    <h3>Actions rapides</h3>
                    <div class="actions-list">
                        <a href="#" class="action-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/>
                                <polyline points="14,2 14,8 20,8"/>
                            </svg>
                            Créer un article
                        </a>
                        <a href="#" class="action-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                                <circle cx="8.5" cy="8.5" r="1.5"/>
                                <polyline points="21,15 16,10 5,21"/>
                            </svg>
                            Ajouter une image
                        </a>
                        <a href="#" class="action-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polygon points="23 7 16 12 23 17 23 7"/>
                                <rect x="1" y="5" width="15" height="14" rx="2" ry="2"/>
                            </svg>
                            Ajouter une vidéo
                        </a>
                        <a href="#" class="action-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M9 19c-5 0-8-3-8-6 0-3 3-6 8-6h2l-3-3m0 6l3-3"/>
                                <path d="M20 12v6a2 2 0 0 1-2 2H6l3-3"/>
                            </svg>
                            Importer du contenu
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <small>© <?= date('Y'); ?> NextLevel. Tous droits réservés.</small>
        </div>
    </footer>
</body>
</html>