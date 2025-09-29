<?php
    $csvPath = __DIR__ . "/data/stock.csv";
    require __DIR__ . "/read.php";
    $aryStocks = $stocks;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stocks CSV Files</title>
</head>
<body>
    <?php 
        foreach($aryStocks as $stock){
            echo("<p>$stocks[0] $stocks[1] </p>");
        }
    ?>
    
</body>
</html>