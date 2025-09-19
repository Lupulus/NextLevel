<?php
// Exemple basique
$message = "Bienvenue sur mon site NextLevel 🚀";
$date = date("d/m/Y H:i:s");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon premier site PHP</title>
</head>
<body>
    <h1><?php echo $message; ?></h1>
    <p>Nous sommes le <?php echo $date; ?></p>
</body>
</html>