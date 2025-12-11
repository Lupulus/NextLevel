<?php
// bdd/jeu_create_action.php — Traitement du formulaire de création de fiche jeu
session_start();

require_once __DIR__ . '/bdd.php';
require_once __DIR__ . '/../includes/auth.php';

// Exige un utilisateur connecté pour créer une fiche (traçabilité)
if (!is_logged_in()) {
    $_SESSION['game_error'] = "Vous devez être connecté pour publier une fiche jeu.";
    header('Location: ../publication.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../publication.php');
    exit;
}

// Récupérer les champs du formulaire
$titre        = trim($_POST['titre'] ?? '');
$dateSortie   = trim($_POST['date_sortie'] ?? '');
$imageUrl     = trim($_POST['image_url'] ?? '');
$noteMoyenne  = trim($_POST['note_moyenne'] ?? '');
$categorie    = trim($_POST['categorie'] ?? '');
$description  = trim($_POST['description'] ?? '');
$plateformes  = trim($_POST['plateformes'] ?? '');
$developpeur  = trim($_POST['developpeur'] ?? '');
$editeur      = trim($_POST['editeur'] ?? '');

$errors = [];

// Validations minimales
if ($titre === '' || strlen($titre) < 2) {
    $errors[] = "Le nom du jeu doit contenir au moins 2 caractères.";
}
if ($dateSortie !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateSortie)) {
    $errors[] = "La date de sortie doit être au format AAAA-MM-JJ.";
}
if ($imageUrl !== '' && !preg_match('~^(https?://|/|assets/)~i', $imageUrl)) {
    $errors[] = "Le lien image doit être une URL valide ou un chemin relatif (/assets/…).";
}
if ($noteMoyenne !== '') {
    if (!is_numeric($noteMoyenne)) {
        $errors[] = "La note moyenne doit être un nombre.";
    } else {
        $val = (float)$noteMoyenne;
        if ($val < 0 || $val > 10) {
            $errors[] = "La note moyenne doit être comprise entre 0 et 10.";
        }
    }
}
if ($categorie === '') {
    $errors[] = "La catégorie est obligatoire.";
}

if (!empty($errors)) {
    $_SESSION['game_error'] = implode("\n", $errors);
    // Mémoriser les anciennes valeurs pour pré-remplir
    $_SESSION['game_old'] = [
        'titre' => $titre,
        'date_sortie' => $dateSortie,
        'image_url' => $imageUrl,
        'note_moyenne' => $noteMoyenne,
        'categorie' => $categorie,
        'description' => $description,
        'plateformes' => $plateformes,
        'developpeur' => $developpeur,
        'editeur' => $editeur,
    ];
    header('Location: ../publication.php');
    exit;
}

try {
    $stmt = $pdo->prepare(
        "INSERT INTO jeux (titre, date_sortie, image_url, note_moyenne, categorie, description, plateformes, developpeur, editeur, statut, created_by)
         VALUES (:titre, :date_sortie, :image_url, :note_moyenne, :categorie, :description, :plateformes, :developpeur, :editeur, 'pending', :created_by)"
    );
    $stmt->execute([
        'titre'        => $titre,
        'date_sortie'  => ($dateSortie !== '' ? $dateSortie : null),
        'image_url'    => ($imageUrl !== '' ? $imageUrl : null),
        'note_moyenne' => ($noteMoyenne !== '' ? $noteMoyenne : null),
        'categorie'    => $categorie,
        'description'  => ($description !== '' ? $description : null),
        'plateformes'  => ($plateformes !== '' ? $plateformes : null),
        'developpeur'  => ($developpeur !== '' ? $developpeur : null),
        'editeur'      => ($editeur !== '' ? $editeur : null),
        'created_by'   => $_SESSION['user_id'] ?? null,
    ]);

    $_SESSION['game_success'] = "Fiche jeu soumise. En attente de validation par un administrateur.";
    unset($_SESSION['game_old']);
} catch (PDOException $e) {
    $_SESSION['game_error'] = "Erreur lors de l'enregistrement de la fiche jeu.";
    error_log('Erreur jeu_create_action: ' . $e->getMessage());
}

header('Location: ../publication.php');
exit;
?>
