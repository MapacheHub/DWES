<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fecha - Inicio - Final</title>
</head>
<body>
    <?php
        //Dias de clse antes de navidad
        $fechaInicio = strtotime("Tuesday");
        $fechaFinal = strtotime("+5 week", $fechaInicio);

        while($fechaInicio < $fechaFinal){
            echo date("d M", $fechaInicio) ."<br>";
            $fechaInicio = strtotime("+1 day", $fechaInicio);
        }
    ?>
</body>
</html>