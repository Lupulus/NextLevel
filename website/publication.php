<?php
// publication.php
session_start();
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/user_nav.php';
require_once __DIR__ . '/bdd/bdd.php';

// Page accessible à tous; l'action de publication exigera une connexion

// Détection du chemin courant pour la navigation
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
$isAccueil = $path === '/' || basename($path) === 'index.php';
$isJeux = str_contains($path, '/jeux/');
$isActu = str_contains($path, '/actu/');
$isAstuces = str_contains($path, '/astuces/');
$isAuth = str_contains($path, '/authentification/');

// Statistiques globales publications + vues cumulées
$totalPublications = 0;
$totalVues = 0;
// Statistique: nombre de commentaires de l'utilisateur connecté
$userCommentsCount = 0;
// Statistiques liées aux astuces
$totalTips = 0;
$totalTipViews = 0;
$userAstuceCommentsCount = 0;
// Jeux: compter uniquement les publications et vues du user connecté
if (function_exists('is_logged_in') && is_logged_in() && !empty($_SESSION['user_id'])) {
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) AS total, COALESCE(SUM(vue), 0) AS vues FROM jeux WHERE created_by = :uid");
        $stmt->execute(['uid' => (int)$_SESSION['user_id']]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $totalPublications = (int)($row['total'] ?? 0);
        $totalVues = (int)($row['vues'] ?? 0);
    } catch (PDOException $e) {
        error_log('publication user jeux stats error: ' . $e->getMessage());
    }
}

// Calculer le nombre de commentaires écrits par l'utilisateur (si connecté)
if (function_exists('is_logged_in') && is_logged_in() && !empty($_SESSION['user_id'])) {
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) AS total FROM commentaire WHERE user_id = :uid");
        $stmt->execute(['uid' => (int)$_SESSION['user_id']]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $userCommentsCount = (int)($row['total'] ?? 0);
    } catch (PDOException $e) {
        error_log('publication comments count error: ' . $e->getMessage());
        $userCommentsCount = 0;
    }
    // Compter les commentaires spécifiques aux astuces pour l'utilisateur
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) AS total FROM commentaire WHERE user_id = :uid AND astuce_id IS NOT NULL");
        $stmt->execute(['uid' => (int)$_SESSION['user_id']]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $userAstuceCommentsCount = (int)($row['total'] ?? 0);
    } catch (PDOException $e) {
        error_log('publication astuce comments count error: ' . $e->getMessage());
        $userAstuceCommentsCount = 0;
    }
}

// Charger la liste des jeux "publiés" (approuvés) pour le sélecteur d'astuces
$publishedGames = [];
try {
    $gstmt = $pdo->query("SELECT id, titre FROM jeux WHERE statut = 'approved' ORDER BY titre ASC");
    $publishedGames = $gstmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
} catch (PDOException $e) {
    error_log('publication games list error: ' . $e->getMessage());
}

// Statistiques Astuces: compter uniquement les astuces et vues du user connecté
if (function_exists('is_logged_in') && is_logged_in() && !empty($_SESSION['user_id'])) {
    try {
        $tstmt = $pdo->prepare("SELECT COUNT(*) AS total, COALESCE(SUM(vue), 0) AS vues FROM astuces WHERE created_by = :uid");
        $tstmt->execute(['uid' => (int)$_SESSION['user_id']]);
        $trow = $tstmt->fetch(PDO::FETCH_ASSOC);
        $totalTips = (int)($trow['total'] ?? 0);
        $totalTipViews = (int)($trow['vues'] ?? 0);
    } catch (PDOException $e) {
        error_log('publication user tips stats error: ' . $e->getMessage());
    }
}

// Catégories Astuces: utiliser les mêmes que pour les jeux
$tipCategories = ['Action', 'Aventure', 'RPG', 'FPS', 'Sport', 'Stratégie', 'Simulation', 'Indé', 'Autre'];

// Mes fiches (Jeux & Astuces) du user connecté
$myGames = [];
$myTips = [];
if (function_exists('is_logged_in') && is_logged_in() && !empty($_SESSION['user_id'])) {
    try {
        $stmt = $pdo->prepare("SELECT id, titre, COALESCE(vue,0) AS vue FROM jeux WHERE created_by = :uid ORDER BY id DESC");
        $stmt->execute(['uid' => (int)$_SESSION['user_id']]);
        $myGames = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    } catch (PDOException $e) {
        error_log('publication my games error: ' . $e->getMessage());
    }
    try {
        $stmt = $pdo->prepare("SELECT id, titre, COALESCE(vue,0) AS vue FROM astuces WHERE created_by = :uid ORDER BY id DESC");
        $stmt->execute(['uid' => (int)$_SESSION['user_id']]);
        $myTips = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    } catch (PDOException $e) {
        error_log('publication my tips error: ' . $e->getMessage());
    }
}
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
    <?php include __DIR__ . '/includes/navbar.php'; ?>

    <!-- Contenu principal -->
    <main class="container content">
        <?php if (!empty($_SESSION['tip_success'])): ?>
            <div class="alert success" role="alert">
                <?= nl2br(htmlspecialchars($_SESSION['tip_success'])) ?>
            </div>
            <?php unset($_SESSION['tip_success']); ?>
        <?php endif; ?>
        <?php if (!empty($_SESSION['tip_error'])): ?>
            <div class="alert error" role="alert">
                <?= nl2br(htmlspecialchars($_SESSION['tip_error'])) ?>
            </div>
            <?php unset($_SESSION['tip_error']); ?>
        <?php endif; ?>
        <?php if (!empty($_SESSION['game_success'])): ?>
            <div class="alert success" role="alert">
                <?= nl2br(htmlspecialchars($_SESSION['game_success'])) ?>
            </div>
            <?php unset($_SESSION['game_success']); ?>
        <?php endif; ?>
        <?php if (!empty($_SESSION['game_error'])): ?>
            <div class="alert error" role="alert">
                <?= nl2br(htmlspecialchars($_SESSION['game_error'])) ?>
            </div>
            <?php unset($_SESSION['game_error']); ?>
        <?php endif; ?>
        <div class="publication-header">
            <h1>Publications</h1>
            <p class="publication-subtitle">Gérez vos contenus et publications</p>
        </div>

        <div class="publication-content">
            <!-- Section principale -->
            <div class="publication-card main-card">
                <div class="card-header">
                    <h2>Mes Jeux</h2>
                    <button class="btn btn--primary" id="openGameModal" type="button">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                        Publier une fiche "Jeu"
                    </button>
                </div>
                
                <div class="publications-list">
                    <?php if (!empty($myGames)): ?>
                        <div class="linear-list" id="myGamesList">
                            <?php foreach ($myGames as $g): ?>
                                <div class="linear-item" data-game-id="<?= (int)$g['id'] ?>">
                                    <span class="linear-title"><?= htmlspecialchars($g['titre']) ?></span>
                                    <span class="linear-views" aria-label="Nombre de vues"><?= (int)$g['vue'] ?> vues</span>
                                    <button class="linear-open btn--icon" type="button" data-game-id="<?= (int)$g['id'] ?>" aria-label="Voir la fiche du jeu">
                                        👁️
                                    </button>
                                    <!-- Proxy caché pour déclencher la modale via le script global -->
                                    <div class="game-card" data-game-id="<?= (int)$g['id'] ?>" style="display:none"></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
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
                            <p>Publiez votre première fiche jeu pour la faire valider par l'administration.</p>
                            <button class="btn btn--secondary" id="openGameModalSecondary" type="button">Créer ma première fiche jeu</button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Sidebar avec statistiques -->
            <div class="publication-sidebar">
                <div class="publication-card stats-card">
                    <h3>Statistiques Jeux</h3>
                    <div class="stats-grid">
                        <div class="stat-item">
                            <span class="stat-number"><?= (int)$totalPublications ?></span>
                            <span class="stat-label">Publications</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number"><?= (int)$totalVues ?></span>
                            <span class="stat-label">Vues</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number"><?= (int)$userCommentsCount ?></span>
                            <span class="stat-label">Commentaires</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="publication-content">
            <!-- Section Astuces -->
            <div class="publication-card main-card">
                <div class="card-header">
                    <h2>Mes Astuces</h2>
                    <button class="btn btn--primary" id="openTipModal" type="button">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                        Publier une fiche "astuce"
                    </button>
                </div>

                <div class="publications-list">
                    <?php if (!empty($myTips)): ?>
                        <div class="linear-list" id="myTipsList">
                            <?php foreach ($myTips as $t): ?>
                                <div class="linear-item" data-astuce-id="<?= (int)$t['id'] ?>">
                                    <span class="linear-title"><?= htmlspecialchars($t['titre']) ?></span>
                                    <span class="linear-views" aria-label="Nombre de vues"><?= (int)$t['vue'] ?> vues</span>
                                    <button class="linear-open btn--icon" type="button" data-astuce-id="<?= (int)$t['id'] ?>" aria-label="Voir la fiche astuce">
                                        👁️
                                    </button>
                                    <!-- Proxy caché pour déclencher la modale via le script global -->
                                    <article class="tip-card" data-astuce-id="<?= (int)$t['id'] ?>" style="display:none"></article>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <div class="empty-icon">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <path d="M4 4h16v4H4z"/>
                                    <path d="M4 10h16v10H4z"/>
                                </svg>
                            </div>
                            <h3>Aucune astuce publiée</h3>
                            <p>Publiez votre première astuce liée à un jeu approuvé.</p>
                            <button class="btn btn--secondary" id="openTipModalSecondary" type="button">Créer ma première astuce</button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <!-- Statistiques Astuces -->
            <div class="publication-sidebar">
                <div class="publication-card stats-card">
                    <h3>Statistiques Astuces</h3>
                    <div class="stats-grid">
                        <div class="stat-item">
                            <span class="stat-number"><?= (int)$totalTips ?></span>
                            <span class="stat-label">Astuces</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number"><?= (int)$totalTipViews ?></span>
                            <span class="stat-label">Vues</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number"><?= (int)$userAstuceCommentsCount ?></span>
                            <span class="stat-label">Commentaires</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <!-- Modal publication Astuce -->
    <div class="modal-overlay" id="tipModalOverlay" hidden></div>
    <div class="modal" id="tipModal" role="dialog" aria-modal="true" aria-labelledby="tipModalTitle" hidden>
        <div class="modal-header">
            <h2 id="tipModalTitle">Publier une astuce</h2>
            <button class="modal-close" id="closeTipModal" aria-label="Fermer">×</button>
        </div>
        <form class="modal-body" method="post" action="bdd/astuce_create_action.php" novalidate>
            <div class="form-grid">
                <div class="form-group">
                    <label for="tip_titre">Titre de l'astuce</label>
                    <input type="text" id="tip_titre" name="titre" required minlength="2" value="<?= htmlspecialchars($_SESSION['tip_old']['titre'] ?? '') ?>" />
                </div>
                <div class="form-group">
                    <label for="tip_jeu_id">Jeu concerné</label>
                    <select id="tip_jeu_id" name="jeu_id" required>
                        <option value="">Sélectionner un jeu publié…</option>
                        <?php foreach ($publishedGames as $g): ?>
                            <option value="<?= (int)$g['id'] ?>" <?= ((isset($_SESSION['tip_old']['jeu_id']) && (int)$_SESSION['tip_old']['jeu_id'] === (int)$g['id']) ? 'selected' : '') ?>><?= htmlspecialchars($g['titre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="tip_image_url">Lien image (optionnel)</label>
            <input type="url" id="tip_image_url" name="image_url" placeholder="https://… ou /assets/… (défaut: assets/default-astuces.jpg)" value="<?= htmlspecialchars($_SESSION['tip_old']['image_url'] ?? '') ?>" />
                </div>
                <div class="form-group">
                    <label for="tip_categorie">Catégorie (optionnel)</label>
                    <select id="tip_categorie" name="categorie">
                        <option value="">Sélectionner une catégorie…</option>
                        <?php
                        $oldTipCat = $_SESSION['tip_old']['categorie'] ?? '';
                        foreach ($tipCategories as $cat) {
                            $selected = ($oldTipCat === $cat) ? 'selected' : '';
                            echo '<option value="' . htmlspecialchars($cat) . '" ' . $selected . '>' . htmlspecialchars($cat) . '</option>';
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group form-wide">
                    <label for="tip_description_editor">Description</label>
                    <!-- Éditeur riche (contenteditable) -->
                    <div class="editor-toolbar" id="tipEditorToolbar" aria-label="Outils de mise en forme">
                        <button type="button" class="btn" data-cmd="bold" aria-label="Gras"><strong>B</strong></button>
                        <button type="button" class="btn" data-cmd="italic" aria-label="Italique"><em>I</em></button>
                        <button type="button" class="btn" data-cmd="underline" aria-label="Souligner"><u>U</u></button>
                        <button type="button" class="btn" data-cmd="insertUnorderedList" aria-label="Liste">• List</button>
                        <button type="button" class="btn" id="tipEditorLinkBtn" aria-label="Lien">Lien</button>
                        <span id="tipEditorCount" style="margin-left:auto;color:#888;">0 / 1000</span>
                    </div>
                    <div id="tip_description_editor" class="rich-editor" contenteditable="true" aria-multiline="true" placeholder="Contenu de l'astuce…" style="min-height:120px;border:1px solid #ddd;border-radius:8px;padding:10px;line-height:1.5;">
                        <?= $_SESSION['tip_old']['description'] ?? '' ?>
                    </div>
                    <!-- Champ réel soumis -->
                    <textarea id="tip_description" name="description" hidden></textarea>
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn" id="cancelTipModal">Annuler</button>
                <button type="submit" class="btn btn--primary">Soumettre pour validation</button>
            </div>
        </form>
        <?php unset($_SESSION['tip_old']); ?>
    </div>

    <!-- Modal publication fiche Jeu -->
    <div class="modal-overlay" id="gameModalOverlay" hidden></div>
    <div class="modal" id="gameModal" role="dialog" aria-modal="true" aria-labelledby="gameModalTitle" hidden>
        <div class="modal-header">
            <h2 id="gameModalTitle">Publier une fiche "Jeu"</h2>
            <button class="modal-close" id="closeGameModal" aria-label="Fermer">×</button>
        </div>
        <form class="modal-body" method="post" action="bdd/jeu_create_action.php" novalidate>
            <div class="form-grid">
                <div class="form-group">
                    <label for="titre">Nom du jeu</label>
                    <input type="text" id="titre" name="titre" required minlength="2" value="<?= htmlspecialchars($_SESSION['game_old']['titre'] ?? '') ?>" />
                </div>
                <div class="form-group">
                    <label for="date_sortie">Date de sortie</label>
                    <input type="date" id="date_sortie" name="date_sortie" value="<?= htmlspecialchars($_SESSION['game_old']['date_sortie'] ?? '') ?>" />
                </div>
                <div class="form-group">
                    <label for="image_url">Lien image</label>
                    <input type="url" id="image_url" name="image_url" placeholder="https://… ou /assets/…" value="<?= htmlspecialchars($_SESSION['game_old']['image_url'] ?? '') ?>" />
                </div>
                <div class="form-group">
                    <label for="note_moyenne">Note moyenne (0–10)</label>
                    <input type="number" id="note_moyenne" name="note_moyenne" min="0" max="10" step="0.1" value="<?= htmlspecialchars($_SESSION['game_old']['note_moyenne'] ?? '') ?>" />
                </div>
                <div class="form-group">
                    <label for="categorie">Catégorie</label>
                    <select id="categorie" name="categorie" required>
                        <?php
                        $cats = ['Action', 'Aventure', 'RPG', 'FPS', 'Sport', 'Stratégie', 'Simulation', 'Indé', 'Autre'];
                        $oldCat = $_SESSION['game_old']['categorie'] ?? '';
                        foreach ($cats as $cat) {
                            $selected = ($oldCat === $cat) ? 'selected' : '';
                            echo '<option value="' . htmlspecialchars($cat) . '" ' . $selected . '>' . htmlspecialchars($cat) . '</option>';
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group form-wide">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="3" placeholder="Résumé, gameplay, contexte…"><?= htmlspecialchars($_SESSION['game_old']['description'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label for="plateformes">Plateformes</label>
                    <input type="text" id="plateformes" name="plateformes" placeholder="PC;PS5;Xbox;Switch" value="<?= htmlspecialchars($_SESSION['game_old']['plateformes'] ?? '') ?>" />
                </div>
                <div class="form-group">
                    <label for="developpeur">Développeur</label>
                    <input type="text" id="developpeur" name="developpeur" value="<?= htmlspecialchars($_SESSION['game_old']['developpeur'] ?? '') ?>" />
                </div>
                <div class="form-group">
                    <label for="editeur">Éditeur</label>
                    <input type="text" id="editeur" name="editeur" value="<?= htmlspecialchars($_SESSION['game_old']['editeur'] ?? '') ?>" />
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn" id="cancelGameModal">Annuler</button>
                <button type="submit" class="btn btn--primary">Soumettre pour validation</button>
            </div>
        </form>
        <?php unset($_SESSION['game_old']); ?>
    </div>

    <script>
    (function(){
        const overlay = document.getElementById('gameModalOverlay');
        const modal = document.getElementById('gameModal');
        const openBtns = [
            document.getElementById('openGameModal'),
            document.getElementById('openGameModalSecondary')
        ].filter(Boolean);
        const closeBtn = document.getElementById('closeGameModal');
        const cancelBtn = document.getElementById('cancelGameModal');

        function openModal(){
            overlay.hidden = false;
            modal.hidden = false;
            document.body.style.overflow = 'hidden';
            const firstInput = modal.querySelector('input, select, textarea');
            if (firstInput) firstInput.focus();
        }
        function closeModal(){
            overlay.hidden = true;
            modal.hidden = true;
            document.body.style.overflow = '';
        }
        openBtns.forEach(btn => btn && btn.addEventListener('click', openModal));
        closeBtn && closeBtn.addEventListener('click', closeModal);
        cancelBtn && cancelBtn.addEventListener('click', closeModal);
        overlay && overlay.addEventListener('click', closeModal);
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modal.hidden) closeModal();
        });
    })();

    (function(){
        const overlay = document.getElementById('tipModalOverlay');
        const modal = document.getElementById('tipModal');
        const openBtns = [
            document.getElementById('openTipModal'),
            document.getElementById('openTipModalSecondary')
        ].filter(Boolean);
        const closeBtn = document.getElementById('closeTipModal');
        const cancelBtn = document.getElementById('cancelTipModal');
        const form = modal ? modal.querySelector('form') : null;
        const editor = document.getElementById('tip_description_editor');
        const hiddenTextarea = document.getElementById('tip_description');
        const toolbar = document.getElementById('tipEditorToolbar');
        const countEl = document.getElementById('tipEditorCount');
        const MAX_LEN = 1000;

        function openModal(){
            overlay.hidden = false;
            modal.hidden = false;
            document.body.style.overflow = 'hidden';
            const firstInput = modal.querySelector('input, select, textarea');
            if (firstInput) firstInput.focus();
        }
        function closeModal(){
            overlay.hidden = true;
            modal.hidden = true;
            document.body.style.overflow = '';
        }
        openBtns.forEach(btn => btn && btn.addEventListener('click', openModal));
        closeBtn && closeBtn.addEventListener('click', closeModal);
        cancelBtn && cancelBtn.addEventListener('click', closeModal);
        overlay && overlay.addEventListener('click', closeModal);
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modal.hidden) closeModal();
        });

        // Éditeur riche: actions de mise en forme
        if (toolbar && editor && countEl) {
            toolbar.addEventListener('click', (e) => {
                const btn = e.target.closest('button');
                if (!btn) return;
                e.preventDefault();
                const cmd = btn.dataset.cmd;
                if (cmd) {
                    document.execCommand(cmd, false, null);
                    editor.focus();
                } else if (btn.id === 'tipEditorLinkBtn') {
                    const url = prompt('Entrer une URL :');
                    if (url) {
                        document.execCommand('createLink', false, url);
                        editor.focus();
                    }
                }
            });

            const updateCount = () => {
                const text = editor.innerText || '';
                countEl.textContent = `${text.length} / ${MAX_LEN}`;
                if (text.length > MAX_LEN) countEl.style.color = '#d9534f'; else countEl.style.color = '#888';
            };
            editor.addEventListener('input', updateCount);
            updateCount();
        }

        // Sanitize riche: conserver b/strong/i/em/u/br/p/div/span/a (href http/https), retirer les attributs non autorisés
        function sanitizeRichText(inputHtml) {
            const temp = document.createElement('div');
            temp.innerHTML = inputHtml || '';
            const allowed = new Set(['b','strong','i','em','u','br','p','div','span','a']);

            function traverse(node) {
                const children = Array.from(node.childNodes);
                for (const child of children) {
                    if (child.nodeType === Node.ELEMENT_NODE) {
                        const tag = child.tagName.toLowerCase();
                        if (allowed.has(tag)) {
                            // Nettoyer les attributs; autoriser uniquement href sur <a> (http/https)
                            const attrs = Array.from(child.attributes);
                            for (const attr of attrs) {
                                if (tag === 'a' && attr.name.toLowerCase() === 'href') {
                                    const href = String(attr.value || '');
                                    if (!/^https?:\/\//i.test(href)) {
                                        child.removeAttribute(attr.name);
                                    }
                                } else {
                                    child.removeAttribute(attr.name);
                                }
                            }
                            traverse(child);
                        } else {
                            // Déballer les éléments non autorisés
                            traverse(child);
                            const parent = child.parentNode;
                            while (child.firstChild) parent.insertBefore(child.firstChild, child);
                            parent.removeChild(child);
                        }
                    }
                    // Les nœuds texte sont conservés
                }
            }

            traverse(temp);

            // Normaliser les conteneurs vides en sauts de ligne pour garder les retours
            Array.from(temp.querySelectorAll('div, p')).forEach(el => {
                const hasContent = (el.textContent && el.textContent.trim().length > 0) || el.querySelector('br');
                if (!hasContent) {
                    const br = document.createElement('br');
                    el.parentNode.replaceChild(br, el);
                }
            });

            // Si aucun tag présent mais des retours, convertir \n en <br>
            const onlyText = (temp.textContent || '').trim();
            if (!temp.querySelector('*') && /\n/.test(inputHtml || '')) {
                return onlyText.split(/\n+/).map(line => line ? line : '').join('<br>');
            }
            return temp.innerHTML;
        }

        // À la soumission: transférer contenu riche (sanitisé) vers textarea cachée
        if (form && editor && hiddenTextarea) {
            form.addEventListener('submit', (e) => {
                const plain = (editor.innerText || '').trim();
                if (plain.length > MAX_LEN) {
                    e.preventDefault();
                    alert('La description dépasse la limite autorisée.');
                    return;
                }
                const rawHtml = editor.innerHTML;
                const safeHtml = sanitizeRichText(rawHtml);
                hiddenTextarea.value = safeHtml;
            });
        }
    })();
    </script>

    <!-- Modales de visualisation des fiches (site-wide) -->
    <?php include __DIR__ . '/includes/game_modal.php'; ?>
    <?php include __DIR__ . '/includes/astuce_modal.php'; ?>
    <script>window.NL_BASE_PATH = '';</script>
    <script src="js/game_modal.js" defer></script>
    <script src="js/astuce_modal.js" defer></script>

    <script>
    // Câblage des boutons "Voir" pour déclencher les modales via les proxies cachés
    (function(){
        document.querySelectorAll('.linear-open[data-game-id]').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.getAttribute('data-game-id');
                const proxy = document.querySelector('.game-card[data-game-id="' + id + '"]');
                if (proxy) proxy.click();
            });
        });
        document.querySelectorAll('.linear-open[data-astuce-id]').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.getAttribute('data-astuce-id');
                const proxy = document.querySelector('.tip-card[data-astuce-id="' + id + '"]');
                if (proxy) proxy.click();
            });
        });
    })();
    </script>

    <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
