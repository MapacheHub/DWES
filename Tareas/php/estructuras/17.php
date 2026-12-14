<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>numeros</title>
</head>
<body>
    <?php
    // $clase = array("lunes", "martes", "miercoles", "jueves", "viernes");

    // // foreach ($clase as $dia){
    // //     echo "$dia <br>";
    // // }

    // $claseN = array("lunes" => "1", "martes" => "2", "miercoles" => "3", "jueves" => "4", "viernes" => "5");

    // foreach ($claseN as $key => $dia){
    //     echo "$key : $dia <br>";
    // }

    // // Mala practica
    // foreach ($clase as $dia):
    //     echo "$dia <br>";
    // endforeach

    $mix = array("cadena", 7, ["12", "doce"]);
    var_dump($mix);
    ?>
</body>
</html>