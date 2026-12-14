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

    var_dump($comida);
    ?>
</body>
</html>