<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>numeros</title>
</head>
<body>
    <?php
    $i = 1;

    while($i < 5){
        echo $i;
        $i ++;
    }

    // Malas practicas
    // while($i < 5):
    //     if ($i == 0) break;
    //     if ($i == 5) continue;
    //     echo $i;
    //     $i ++;
    // endwhile

    ?>
</body>
</html>