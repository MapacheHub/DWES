<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>numeros</title>
</head>
<body>
    <?php
    $coches = array("marca" => "toyota", "modelo" => "corola");
    $coches["color"] = "negro mate";

    $coches += ["año" => 2026];
    var_dump($coches);
    ?>
</body>
</html>