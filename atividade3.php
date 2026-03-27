<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atividade 3</title>
</head>
<body>
    <h1> <?php
    
    $FavCar = array("BMW", "X7", "iX");

    foreach ($FavCar as $FavCar) {
        echo "$FavCar <br>";
    if ($FavCar == "BMW") {
        echo "Carros dessa marca pertencente a este usuario! <br>";
    }
}
?>
</body>
</html>