<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercio 2.3: Calculadora usando print</title>
</head>
<body>
    <?php
        $a = 3;
        $b = 4;
        echo "Esto lo imprimi usando 'Echo' <br>";
        echo "Los numeros son " . $a . " y " . $b . "<br>";
        echo "Suma: " . $a + $b ."<br>";
        echo "Resta: " . $a - $b . "<br>";
        echo "Multiplicaion: " . $a * $b ."<br>";
        echo "Division: " . $a / $b . "<br>";

        print "<br> <br> <br>";

        print "Esto lo imprimi usando 'Print' <br>";
        print "Los numeros son " . $a . " y " . $b . "<br>";
        print "Suma: " . $a + $b ."<br>";
        print "Resta: " . $a - $b . "<br>";
        print "Multiplicaion: " . $a * $b ."<br>";
        print "Division: " . $a / $b . "<br>";
    ?>
</body>
</html>