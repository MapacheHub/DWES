<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>numeros</title>
</head>
<body>
    <?php
    $i = 0;

    do {
        echo $i;
        $i++;
    } while ($i < 11);

// Malas practicas
    // do {
    //     if ($i == 5) break;
    //     if ($i < 5) continue;
    //     echo $i;
    //     $i++;
    // } while ($i < 11);
    ?>
</body>
</html>