<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atividade 2</title>
</head>
<body>
    <h1> <?php
    $nome = "Julia";
    $favcolor = "púrpura";

    echo "<h2> Oi, $nome!</h>";

    switch($favcolor){
        case "púrpura":
            echo "Your favorite color is púrpura!";
            break;

        case "marrón";
            echo "Your favorite color is marrón!";
            break;

        default:
            echo"Your favorite color is neither red, blue, nor green!";
    }

    ?>
</body>
</html>