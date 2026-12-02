<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 9</title>
</head>
<body>

<?php

if (isset($_GET['nom'])) {
    $nom = htmlspecialchars($_GET['nom']);
    echo "<p>Joyeux anniversaire $nom</p>";
} else {
    echo "<p>Le paramètre nom n'est pas présent dans l'url</p>";
}

?>

</body>
</html>