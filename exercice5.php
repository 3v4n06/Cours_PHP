<?php
    $films = [
        ["titre" => "Cars", "annee" => 2006, "realisateur" => "John Lasseter"],
        ["titre" => "Le Roi Lion", "annee" => 1994, "realisateur" => "Roger Allers"],
        ["titre" => "Inception", "annee" => 2010, "realisateur" => "Christopher Nolan"]
    ];
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Mes films</h1>
    <ul>
        <?php foreach ($films as $film) { ?>
            <li>
                <?php echo $film["titre"] . " (" . $film["annee"] . ") - " . $film["realisateur"]; ?>
            </li>
        <?php } ?>
    </ul>
</body>
</html>