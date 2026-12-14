<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fecha - Hora</title>
</head>
<body>
    <?php
        // seleccionamos zona horaria
        date_default_timezone_set("Europe/Madrid");

        echo "La fecha y hora actual: ".date("d/m/Y - H:i:s")."<br>";

        // Cojemos y mostramos la zona horaria
        echo date_default_timezone_get()."<br>";

        // seleccionamos zona horaria de canarias
        date_default_timezone_set("Atlantic/Canary");
        echo "La fecha y hora actual: ".date("d/m/Y - H:i:s")."<br>";

        // Cojemos y mostramos la zona horaria
        echo date_default_timezone_get()."<br>";

        // Tiempo unix(desde el 1 de enero de 1970 a als 0:00 horas GMT)

        $dia = mktime(0, 0, 0, 11, 16, 2026);
        echo "fecha unix es segundos desde el 16 de noviembre<br>";
        echo $dia."<br>";

        echo "ahora son: ".time(). " en tiempo unix<br>";

        $t = time();
        $tiempoActual = date("d-m-y- H:i:s" , $t);
        echo "Hora actual unix: ".$tiempoActual;

    ?>
</body>
</html>