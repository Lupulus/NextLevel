<?php
// Rend les cartes d'astuces à partir de $tips (défini dans astuces.php)
if (!isset($tips)) { $tips = []; }

if (!$tips) {
    echo '<p style="color:#bdbdbd;">Aucune astuce trouvée pour ces critères.</p>';
    return;
}

foreach ($tips as $tip) {
    $id = (int)($tip['id'] ?? 0);
    $titre = htmlspecialchars($tip['titre'] ?? 'Astuce');
    // Normalisation robuste du chemin d'image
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
    $cat = htmlspecialchars($tip['categorie'] ?? 'Divers');
    $vue = (int)($tip['vue'] ?? 0);
    echo "<article class='tip-card' data-astuce-id='{$id}'>";
    echo "  <div class='tip-image-wrap'>";
    echo "    <img src='{$img}' alt='Image astuce' loading='lazy' referrerpolicy='no-referrer' />";
    echo "  </div>";
    echo "  <span class='views-badge'>{$vue} vues</span>";
    echo "  <div class='tip-info'>";
    echo "    <h3 class='tip-title'>{$titre}</h3>";
    echo "    <div class='tip-meta'><span class='tip-category'>{$cat}</span></div>";
    echo "  </div>";
    echo "</article>";
}
