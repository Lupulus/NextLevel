<?php
// jeux/games_list_render.php — rendu partiel de la grille des jeux filtrés
// Utilisable en inclusion (avec $games déjà fourni) ou en endpoint AJAX (calc interne)

if (!isset($games) || !is_array($games)) {
    // Calcul interne pour usage AJAX
    require_once __DIR__ . '/../bdd/bdd.php';

    $cat = trim($_GET['cat'] ?? 'all');
    $q   = trim($_GET['q'] ?? '');
    $orderParam = $_GET['order'] ?? '';
    $dirParam = strtolower($_GET['dir'] ?? '');
    $allowedOrder = [ 'note' => 'note_moyenne', 'vue' => 'vue', 'titre'=> 'titre', 'date' => 'date_sortie', 'recent' => 'created_at' ];
    $orderBy = $allowedOrder[$orderParam] ?? 'created_at';
    $dir = in_array($dirParam, ['asc','desc'], true) ? $dirParam : ($orderBy === 'titre' ? 'asc' : 'desc');

    $sql = "SELECT id, titre, image_url, categorie, plateformes, vue FROM jeux WHERE statut='approved'";
    $params = [];
    if ($cat !== '' && strtolower($cat) !== 'all') { $sql .= " AND categorie = :cat"; $params['cat'] = $cat; }
    if ($q !== '') {
        $sql .= " AND (titre LIKE :qAny)";
        $params['qAny'] = '%' . $q . '%';
    }
    $sql .= " ORDER BY $orderBy $dir LIMIT 60";

    $games = [];
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $games = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log('games_list_render.php: games fetch error: ' . $e->getMessage());
        $games = [];
    }
}

?>
<div class="games-grid">
    <?php foreach ($games as $g):
        $img = htmlspecialchars(($g['image_url'] ?? '') ?: '../assets/default-actu.png');
        $titre = htmlspecialchars($g['titre'] ?? 'Jeu');
        $catLabel = htmlspecialchars($g['categorie'] ?? '');
        $plats = htmlspecialchars($g['plateformes'] ?? '');
        $vues = (int)($g['vue'] ?? 0);
    ?>
        <div class="game-card" title="<?= $titre ?>" data-game-id="<?= (int)($g['id'] ?? 0) ?>">
            <div class="image-wrap">
                <img src="<?= $img ?>" alt="<?= $titre ?>">
                <span class="views-badge" aria-label="Nombre de vues"><?= $vues ?></span>
            </div>
            <div class="game-info">
                <div class="game-title"><?= $titre ?></div>
                <div class="game-meta"><?= $catLabel ?></div>
                <?php if ($plats): ?>
                    <div class="game-meta"><?= $plats ?></div>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>
