<?php
    echo "Hello !";
    $prenom = "John";
    $age = 13;
?> 
<h1> Le prenom est : <?= $prenom ?> </h1>

<?php 
    if ($age >= 18) {
        echo "Vous pouvez jouer";
    } else {
        echo "Vous ne pouvez pas jouer, PETIOT !!";
    }
?>