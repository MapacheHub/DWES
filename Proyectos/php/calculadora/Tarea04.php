<!DOCTYPE html>
	<head>
	</head>
	<body>
		<?php
			$a = 5;	echo "A = $a <br>";
			$b = 7;	echo "B = $b <br>";

			$suma = $a + $b;		echo "Suma de 2 numeros: $suma <br>";
			$resta = $a - $b;		echo "Resta de 2 numeros: $resta <br>";
			$multi = $a * $b;		echo "Multiplicacion de 2 numeros: $multi <br>";
			$divi = $a / $b;		echo "Division de 2 numeros: $divi <br>";
			$resto = $a % $b;		echo "El resto entre dos numeros: $resto <br>";
			$eleva = $a ** $b;		echo "Un numero elevado a otro: $eleva <br>";
			$negativo = -$a;		echo "El negativo de un numero$negativo <br>";

			$preincremento = ++$a;		echo "Preincremento: $preincremento <br>";
			$predecremento = --$a;		echo "Predecremento: $predecremento <br>";
			$poscremento = $a++;		echo "Poscremento: $poscremento <br>";
			$posdecremento = $a--;		echo "Posdecremento: $posdecremento <br>";

			$mayorQue = $a > $b;		echo "A es mayor que B: $mayorQue <br>";
			$menorQue = $a < $b;		echo "A es menor que B: $menorQue <br>";
			$igualQue = $a == $b;		echo "A es igual a B: $igualQue <br>";
			$identicoQue = $a === $b;	echo "A es identico a B: $identicoQue <br>";
			$noIgualQue = $a != $b;		echo "A no es igual a B: $noIgualQue <br>";
			$NoidenticoQue = $a !== $b;	echo "A no es identico a B: $NoidenticoQue <br>";

			$Y = $a and $b;			echo "A AND B: $Y <br>";
			$O = $a or $b;			echo "A OR B: $O <br>";
			$XO = $a xor $b;		echo "A XOR B: $XO <br>";
		?>
	</body>
</html>