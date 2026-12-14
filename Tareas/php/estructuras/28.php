<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>numeros</title>
</head>
<body>
    <?php
    $fruta = array("platano", "manzana", "pera");
    array_push($fruta, "naranja", "mandarina", "limon", "lima");

    array_unshift($fruta, "kiwi", "fresa");

    $comidaNoSaludable = array("pizza", "hamburguesa", "chocolate");

    $comida = array_merge($fruta, $comidaNoSaludable);

    array_splice($comida, 9, 11);
    var_dump($comida);
    echo "<br>";
    array_pop($comida);
    var_dump($comida);
    echo "<br>";

    array_shift($comida);
    var_dump($comida);
    ?>
</body>
</html>