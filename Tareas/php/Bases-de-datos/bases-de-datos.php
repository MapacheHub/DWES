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

    // II. crear la conexion
    // 1. mysqli
    $conn = new mysqli($serverName, $username, $password, $bdname);

    // 1.1 Comprobar la conexion 
    if ($conn -> connect_error) {
        die ("conexion fallida". $conn -> connect_error." Lo has matado!! :)");
    }
    echo "Conexion establecida correctamente :)";

    // 1.2 Cerrar la conexion
    // a) Programacion Estructurada
    mysqli_close($conn);
    // b) Programacion orientada a objetos
    $conn -> close();
    // 2. PDO
    try {
        $conn = new PDO("mysql:host=$serverName;dbname=$bdname", $username, $password);

        // 2.1 Comprobar la conexion 
        $conn ->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION /* versiones anteriores a la 8.0 necesitan PDO::ATTR_ERRMODE_EXCEPTION */);
        echo "Conexion establecida exitosamente :)";

    } catch (PDOException $e) {
        echo "conexion fallida". $e -> getMessage()." Lo has matado!! :)";
    }
    $conn = null;
?>