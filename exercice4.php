<?php
    $user = [
        "first_name" => "Evan",
        "last_name" => "PULICE",
        "email" => "evanpulice@example.fr"
    ];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1><?php echo $user["first_name"] . " " . $user["last_name"]; ?></h1>
    <p><?php echo $user["email"]; ?></p>
</body>
</html>