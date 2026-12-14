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

    // III insertar en tabla tabla
    $sql = "INSERT INTO users (firsname ,lastname ,email)
    Values ('jorge','Camblor','jorgecd70@educastur.es')";
// comprobacion
    if ($conn -> query($sql) == TRUE) {
        echo "Tablacreada correctamente";
    } else {
        Echo "Error: No se puede crear la tabla";
    }

    // IV. cerrar la conexion
    $conn -> close();
?>