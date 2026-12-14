<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>numeros</title>
</head>
<body>
    <?php
    $clase = array("Viernes", "Domingo");
    $clase[0] = "Sabado";
    var_dump($clase);

    foreach($clase as $dia){
        echo $dia;
    }
    ?>
</body>
</html>