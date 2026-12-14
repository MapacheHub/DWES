<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>numeros</title>
</head>
<body>
    <?php
    $a = 8;

    $resultado = match ($nota) {
        0 ,1 ,2 ,3 ,4 => "Suspenso",
        5 => "Suficiente",
        6 => "Bien",
        7 ,8 => "Notable",
        9 ,10 => "Sobresaliente",
        default => "Sin nota",
    };

    echo $nota;
    ?>
</body>
</html>