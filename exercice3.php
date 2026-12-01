<?php 
    $userName = "Evan";
    $score = 3;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p> 
        <?php 
            if ($score < 100) {
                echo "Il faut au moins 100 points pour accéder au niveau bonus.";
            } else {
                echo "Bienvenu dans le niveau bonus, $userName !";
            }
        ?>
    </p>
</body>
</html>