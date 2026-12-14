<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hora</title>
</head>
<body>
    <?php
        // Formato 24 horas una "a" o "p" justo detras de la h para definir la zona horaria
        echo "La hora es: " .date("H:i:s")."<br>";

        // Formato 12 horas
        echo "La hora es: " .date("h:i:s")."<br>";
    ?>
</body>
</html>