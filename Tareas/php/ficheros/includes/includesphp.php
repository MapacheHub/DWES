<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Includes</title>
</head>
<body>
    <?php
        include("cabezera.php");
        include("menu-superior.php");
        require("requiere.php");
        include("menu-lateral.php");
        include("pie.php");
    ?>
</body>
</html>