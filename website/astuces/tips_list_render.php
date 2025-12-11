<?php
// astuces/tips_list_render.php — rendu partiel de la grille des astuces filtrées
// Utilisable en inclusion (avec $tips déjà fourni) ou en endpoint AJAX (calc interne)

if (!isset($tips) || !is_array($tips)) {
    // Calcul interne pour usage AJAX
    require_once __DIR__ . '/../bdd/bdd.php';

    $cat = trim($_GET['cat'] ?? 'all');
    $q   = trim($_GET['q'] ?? '');
    $orderParam = $_GET['order'] ?? '';
    $dirParam = strtolower($_GET['dir'] ?? '');
    $allowedOrder = [ 'popular' => 'vue', 'az' => 'titre', 'recent' => 'created_at' ];
    $orderBy = $allowedOrder[$orderParam] ?? 'created_at';
    $dir = in_array($dirParam, ['asc','desc'], true) ? $dirParam : ($orderBy === 'titre' ? 'asc' : 'desc');

    $sql = "SELECT id, titre, image_url, categorie, vue FROM astuces WHERE statut='approved'";
    $params = [];
    if ($cat !== '' && strtolower($cat) !== 'all') { $sql .= " AND categorie = :cat"; $params['cat'] = $cat; }
    if ($q !== '') { $sql .= " AND titre LIKE :q"; $params['q'] = '%' . $q . '%'; }
    $sql .= " ORDER BY $orderBy $dir LIMIT 60";

    $tips = [];
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $tips = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log('tips_list_render.php: tips fetch error: ' . $e->getMessage());
        $tips = [];
    }
}
?>
<section class="tips-grid">
<?php if (!$tips): ?>
  <p style="color:#bdbdbd;">Aucune astuce trouvée pour ces critères.</p>
<?php else: ?>
  <?php foreach ($tips as $tip):
    $id = (int)($tip['id'] ?? 0);
    $titre = htmlspecialchars($tip['titre'] ?? 'Astuce');
    $rawImg = $tip['image_url'] ?? '';
    if ($rawImg === '' || $rawImg === null) {
        $rawImg = '../assets/default-astuces.jpg';
    } else {
        if (preg_match('#^(https?://|data:|blob:|//)#i', $rawImg)) {
            $rawImg = $rawImg;
        } elseif ($rawImg[0] === '/') {
            $rawImg = $rawImg;
        } else {
            $rawImg = '../' . ltrim($rawImg, '/');
        }
    }
    $img = htmlspecialchars($rawImg);
    $catLabel = htmlspecialchars($tip['categorie'] ?? 'Divers');
    $vue = (int)($tip['vue'] ?? 0);
  ?>
    <article class="tip-card" data-astuce-id="<?= $id ?>">
      <div class="tip-image-wrap">
        <img src="<?= $img ?>" alt="Image astuce" loading="lazy" referrerpolicy="no-referrer" />
      </div>
      <span class="views-badge"><?= $vue ?> vues</span>
      <div class="tip-info">
        <h3 class="tip-title"><?= $titre ?></h3>
        <div class="tip-meta"><span class="tip-category"><?= $catLabel ?></span></div>
      </div>
    </article>
  <?php endforeach; ?>
<?php endif; ?>
</section>
