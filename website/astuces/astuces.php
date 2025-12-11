<?php
session_start();
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../bdd/bdd.php';

// Paramètres de filtre
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$cat = isset($_GET['cat']) ? trim($_GET['cat']) : '';
$order = isset($_GET['order']) ? trim($_GET['order']) : 'recent';
// Direction pour tri (asc/desc) — par défaut desc sauf pour titre
$dirParam = strtolower($_GET['dir'] ?? '');

// Récupérer les catégories existantes (fusion avec un set par défaut pour cohérence visuelle)
$catsDefault = ['Action', 'Aventure', 'RPG', 'FPS', 'Sport', 'Stratégie', 'Simulation', 'Indé', 'Autre'];
$availableCats = $catsDefault;
try {
    $stmt = $pdo->query("SELECT DISTINCT categorie FROM astuces WHERE categorie IS NOT NULL AND categorie <> '' ORDER BY categorie ASC");
    $rowsCats = $stmt->fetchAll(PDO::FETCH_COLUMN) ?: [];
    if (!empty($rowsCats)) {
        $availableCats = array_values(array_unique(array_merge($availableCats, $rowsCats)));
        sort($availableCats, SORT_NATURAL | SORT_FLAG_CASE);
    }
} catch (Exception $e) {
    $availableCats = $catsDefault;
}

// Construire requête des astuces
$sql = "SELECT id, titre, image_url, categorie, vue FROM astuces WHERE statut = 'approved'";
$params = [];
if ($q !== '') { $sql .= " AND titre LIKE :q"; $params[':q'] = "%$q%"; }
if ($cat !== '' && strtolower($cat) !== 'all') { $sql .= " AND categorie = :cat"; $params[':cat'] = $cat; }

switch ($order) {
    case 'popular':
        $sql .= " ORDER BY vue DESC, id DESC"; break;
    case 'az':
        $sql .= " ORDER BY titre ASC"; break;
    case 'recent':
    default:
        $sql .= " ORDER BY id DESC"; break;
}

$tips = [];
try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $tips = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
} catch (Exception $e) {
    $tips = [];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>NextLevel – Astuces</title>
  <link rel="stylesheet" href="../css/styles-accueil.css" />
  <link rel="stylesheet" href="../css/styles-astuces.css" />
  <link rel="stylesheet" href="../css/styles-jeux.css" />
  <link rel="stylesheet" href="../css/styles-game-modal.css" />
  <link rel="icon" href="../assets/favicon.ico" />
</head>
<body>
  <?php include __DIR__ . '/../includes/navbar.php'; ?>

  <main class="container content">
    <div class="astuces-header">
      <h1 class="astuces-title">Astuces</h1>
      <p class="astuces-subtitle">Retrouvez des conseils et tips par jeu, avec filtres et catégories.</p>
    </div>

    <!-- Barre de filtres (reprend le style/markup de jeux.php) -->
    <section class="filters-bar" aria-label="Filtres des astuces">
      <form method="get" class="filters-form">
        <div class="filters-group">
          <input type="search" name="q" class="search-input" placeholder="Rechercher une astuce…" value="<?= htmlspecialchars($q) ?>" aria-label="Rechercher" />
        </div>
        <div class="filters-group categories-scroll" aria-label="Catégories">
          <a href="?cat=all<?= $q ? '&q=' . urlencode($q) : '' ?>" class="cat-chip<?= (strtolower($cat)==='all' || $cat==='') ? ' is-active' : '' ?>">Tout</a>
          <?php foreach ($availableCats as $c): ?>
            <a href="?cat=<?= urlencode($c) ?><?= $q ? '&q=' . urlencode($q) : '' ?>" class="cat-chip<?= ($cat === $c) ? ' is-active' : '' ?>"><?= htmlspecialchars($c) ?></a>
          <?php endforeach; ?>
        </div>
        <div class="filters-group" aria-label="Tri">
          <a class="sort-chip<?= ($order==='popular') ? ' is-active' : '' ?>" href="?order=popular&dir=desc<?= $q? '&q=' . urlencode($q):'' ?><?= ($cat && strtolower($cat)!=='all')? '&cat=' . urlencode($cat):'' ?>">Populaire</a>
          <a class="sort-chip<?= ($order==='az') ? ' is-active' : '' ?>" href="?order=az&dir=asc<?= $q? '&q=' . urlencode($q):'' ?><?= ($cat && strtolower($cat)!=='all')? '&cat=' . urlencode($cat):'' ?>">A → Z</a>
          <a class="sort-chip<?= ($order==='recent') ? ' is-active' : '' ?>" href="?order=recent&dir=desc<?= $q? '&q=' . urlencode($q):'' ?><?= ($cat && strtolower($cat)!=='all')? '&cat=' . urlencode($cat):'' ?>">Récents</a>
        </div>
        <button type="submit" class="btn btn--primary">Filtrer</button>
        <a href="?cat=all" class="reset-link">Réinitialiser</a>
      </form>
    </section>

    <section class="tips-grid">
      <?php include __DIR__ . '/astuces_list_render.php'; ?>
    </section>

    <div class="spacer"></div>
  </main>

  <?php include __DIR__ . '/../includes/footer.php'; ?>
  <?php include __DIR__ . '/../includes/astuce_modal.php'; ?>

  <script>
    window.NL_BASE_PATH = '../';
  </script>
  <script src="../js/astuce_modal.js"></script>
  <script src="../js/user-menu.js"></script>
  <script src="../js/filters_tips_ajax.js" defer></script>
</body>
</html>
