<?php
// bdd/astuce_create_action.php — Traitement du formulaire de création d'astuce
session_start();

require_once __DIR__ . '/bdd.php';
require_once __DIR__ . '/../includes/auth.php';

// Exige un utilisateur connecté pour créer une astuce (traçabilité)
if (!is_logged_in()) {
    $_SESSION['tip_error'] = "Vous devez être connecté pour publier une astuce.";
    header('Location: ../publication.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../publication.php');
    exit;
}

// Récupérer les champs du formulaire
$titre       = trim($_POST['titre'] ?? '');
$jeuId       = (int)($_POST['jeu_id'] ?? 0);
$imageUrl    = trim($_POST['image_url'] ?? '');
$categorie   = trim($_POST['categorie'] ?? '');
$description = trim($_POST['description'] ?? '');

$errors = [];

// Validations minimales
if ($titre === '' || strlen($titre) < 2) {
    $errors[] = "Le titre de l'astuce doit contenir au moins 2 caractères.";
}
if ($jeuId <= 0) {
    $errors[] = "Veuillez sélectionner un jeu publié.";
}
if ($imageUrl !== '' && !preg_match('~^(https?://|/|assets/)~i', $imageUrl)) {
    $errors[] = "Le lien image doit être une URL valide ou un chemin relatif (/assets/…).";
}

// Mémoriser les anciennes valeurs pour pré-remplir en cas d'erreur
if (!empty($errors)) {
    $_SESSION['tip_error'] = implode("\n", $errors);
    $_SESSION['tip_old'] = [
        'titre' => $titre,
        'jeu_id' => $jeuId,
        'image_url' => $imageUrl,
        'categorie' => $categorie,
        'description' => $description,
    ];
    header('Location: ../publication.php');
    exit;
}

try {
    // Vérifier que le jeu existe et est approuvé
    $check = $pdo->prepare("SELECT id FROM jeux WHERE id = :id AND statut = 'approved' LIMIT 1");
    $check->execute([':id' => $jeuId]);
    if (!$check->fetchColumn()) {
        $_SESSION['tip_error'] = "Le jeu sélectionné est invalide ou non approuvé.";
        $_SESSION['tip_old'] = [
            'titre' => $titre,
            'jeu_id' => $jeuId,
            'image_url' => $imageUrl,
            'categorie' => $categorie,
            'description' => $description,
        ];
        header('Location: ../publication.php');
        exit;
    }

    // Fallback image par défaut si non fourni (chemin absolu stable)
    if ($imageUrl === '') {
        // Stocker un chemin relatif (sans slash initial) pour rester portable
        $imageUrl = 'assets/default-astuces.jpg';
    }

    // Insertion astuce: statut draft pour validation par admin
    $stmt = $pdo->prepare(
        "INSERT INTO astuces (titre, description, image_url, categorie, jeu_id, statut, created_by)
         VALUES (:titre, :description, :image_url, :categorie, :jeu_id, 'draft', :created_by)"
    );
    $stmt->execute([
        ':titre' => $titre,
        ':description' => ($description !== '' ? $description : null),
        ':image_url' => $imageUrl,
        ':categorie' => ($categorie !== '' ? $categorie : null),
        ':jeu_id' => $jeuId,
        ':created_by' => $_SESSION['user_id'] ?? null,
    ]);

    $_SESSION['tip_success'] = "Astuce soumise. En attente de validation par un administrateur.";
    unset($_SESSION['tip_old']);
} catch (PDOException $e) {
    $_SESSION['tip_error'] = "Erreur lors de l'enregistrement de l'astuce.";
    error_log('Erreur astuce_create_action: ' . $e->getMessage());
}

header('Location: ../publication.php');
exit;
?>
