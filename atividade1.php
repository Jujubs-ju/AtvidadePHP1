<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atividade 1</title>
</head>
<body>
    <h1> <?php
$nome = "Julia";
$t = date("H");

echo "<h2> Oi, $nome!</h2>";

if($t <10){
    echo "buen día";
}elseif($t <20){
    echo "buenas tardes!";
}else{
    echo "buenas noches!";
}

?>

</body>
</html>