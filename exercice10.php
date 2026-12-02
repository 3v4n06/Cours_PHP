<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 10</title>
</head>
<body>
    <form method="post">
        <label for="first_name">Prénom :</label>
        <input type="text" id="first_name" name="first_name">

        <label for="last_name">Nom :</label>
        <input type="text" id="last_name" name="last_name">

        <input type="submit" value="Envoyer">
    </form>

<?php

if (isset($_POST['first_name']) && isset($_POST['last_name'])) {
    $prenom = htmlspecialchars($_POST['first_name']);
    $nom = htmlspecialchars($_POST['last_name']);
    echo "<p>Bonjour $prenom $nom</p>";
}
?>

</body>
</html>