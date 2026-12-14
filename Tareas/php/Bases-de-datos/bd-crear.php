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

    // II. crear la conexion con mysqli
    $conn = new mysqli($serverName, $username, $password);

    // 1.1 Comprobar la conexion 
    if ($conn -> connect_error) {
        die ("conexion fallida". $conn -> connect_error." Lo has matado!! :)");
    }
    echo "Conexion establecida correctamente :)";

    // III crear base de datos
    $sql = "CREATE DATABASE dbname";
    if ($conn -> query($sql) == TRUE) {
        echo "Bases de datos creada correctamente";
    } else {
        Echo "Error: No se puede crear la base de datos ";
    }

    // IV. cerrar la conexion
    $conn -> close();
?>