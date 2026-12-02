<?php
$villes = [
    ["name" => "Montpellier", "weather" => "Nuageux", "min_temp" => 1,  "max_temp" => 6],
    ["name" => "Paris",       "weather" => "Pluie",      "min_temp" => 3,  "max_temp" => 8],
    ["name" => "Nice",        "weather" => "Ensoleillé",    "min_temp" => 7,  "max_temp" => 14],
    ["name" => "Lille",       "weather" => "Brouillard", "min_temp" => -1, "max_temp" => 4],
    ["name" => "Marseille",   "weather" => "Venteux",    "min_temp" => 5,  "max_temp" => 12],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP Météo</title>
</head>
<body>

    <h1>Météo</h1>

    <form method="post">
        <label for="ville">Choisis une ville :</label>
        <select name="ville" id="ville">
            <?php
            foreach ($villes as $index => $ville) {
                echo "<option value=\"$index\">" . $ville["name"] . "</option>";
            }
            ?>
        </select>
        <input type="submit" value="Voir la météo">
    </form>

    <?php
    if (isset($_POST["ville"]) && isset($villes[$_POST["ville"]])) {
        $villeChoisie = $villes[$_POST["ville"]];

        echo "<h2>" . $villeChoisie["name"] . "</h2>";
        echo "<h3>" . $villeChoisie["weather"] . "</h3>";
        echo "<p>Température mini : " . $villeChoisie["min_temp"] . "° - Température max : " . $villeChoisie["max_temp"] . "°</p>";
    }
    ?>

</body>
</html>
