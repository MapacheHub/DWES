<?php
    // ----------------------------------------------------------------------------------------------------------------------------------------------------------
    // conexion a la base de datos
    // ----------------------------------------------------------------------------------------------------------------------------------------------------------
    // I. Datos para realizar la conexion
    // 1. Servidor donde esta alojado
    $serverName = "localhost";

    // 2. Usuario 
    $username = "username";

    // 3. Clave
    $password = "password";

    // 4. Base de datos (BD)
    $bdname = "mydb";

    // II. crear la conexion con mysqli
    $conn = new mysqli($serverName, $username, $password);

    // 1.1 Comprobar la conexion 
    if ($conn -> connect_error) {
        die ("conexion fallida". $conn -> connect_error." Lo has matado!! :)");
    }
    echo "Conexion establecida correctamente :)";

    // III seleccionamos datos de la tabla
    // $sql = "SELECT id, firstname, lastname, email from users";

    // Clausala: WHERE
    // $sql = "SELECT id, firstname, lastname, email from users WHERE lastname='Gonzalez'";

    // Clausala: ORDER BY
    $sql = "SELECT id, firstname, lastname, email from users ORDER BY lastname='Gonzalez'";
    
// comprobacion
    if ($conn -> query($sql) == TRUE) {
        echo "Tablacreada correctamente";
    } else {
        Echo "Error: No se puede crear la tabla";
    }

    // IV. cerrar la conexion
    $conn -> close();
?>