<?php 
    function getPriceWithVAT($price, $vat) {
        return $price + $price*$vat/100;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
        $price = 1000;
        $priceWithTax = getPriceWithVAT($price, 20);    
    ?>
    <p>PC Portable DELL: <?php echo $price; ?> euros HT soit <?php echo $priceWithTax; ?> euros TTC</p>    
</body>
</html>