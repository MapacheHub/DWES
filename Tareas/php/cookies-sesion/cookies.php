<?php

    /*
    Usa "cookies" es un pequeño fragmentod e texto

    que puede recuperar despues
        nombre usuario
        contenido cesto de la compra

    */

    /* 1. Crear galleta */

    /*
        Funcion setcookie()
        Parametros:
            - name (obligatorio):  Nombre de la cookie
            - value (opcional): valor de la cookie
            - expire (opcional): fecha de expiracion
            - path (opcional): la ruta del servidor donde esta la cookie
            - domine (opcional): dominio de la cookie
            - secure (opcional): la conexion solo se puede efectuar si la conexion es HTTPS
            - httponly (opcional): si es true, solo se puede acceder a ella a traves de HTTPS

        Nota:
        A la funcion "setCookie()" hay que llamrla antes de que se envie cualqueir resultado de la peticion ya que las cookies forman parte de esa cabecera HTTP
    */

    /* 2. Recuperar cookie */

    /*
        La variable superglobal $_cookie nos permite recuperar el valor de una "cookie"
    */

    $cookiename = "username";
    $cookievalue = "Pepe";


    /* 1. crear galleta */

    setcookie($cookiename, $cookievalue);

?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cookies</title>
</head>
<body>
    <?php  
    
        if (isset($_COOKIE[$cookiename])){
            echo "Cookie: " . $cookiename . " en el cliente <br>";
            echo "Valor: " . htmlspecialchars($_COOKIE[$cookiename]);
        } else {
            echo "Cookie: " . $cookiename . " no esta en el cliente <br>";
        }

    ?>
</body>
</html>