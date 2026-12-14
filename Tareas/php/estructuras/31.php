<?php
    //Recojo los numeros 1 y dos
    $num1 = $_POST['numero1'];
    $num2 = $_POST['numero2'];

    //Recojo la operacion
    $operacion = $_POST['oper'];

    //Establezco las operaciones
    $suma = $num1 + $num2;
    $resta = $num1 - $num2;
    $mult = $num1 * $num2;
    $div = $num1 / $num2;

    //determino la operacion a seguir
    if ("sumar" == $operacion) {
        echo "Resultado: ", $suma;
    } else if ("restar" == $operacion) {
        echo "Resultado: ", $resta;
        }else if ("multi" == $operacion) {
            echo "Resultado: ", $mult;
            } else if ("divi" == $operacion) {
                echo "Resultado: ", $div;
                } else echo "pero escoje algo";
?>