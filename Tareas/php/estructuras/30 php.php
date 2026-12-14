<?php
//usar get es una mala practica por que atraves de la url se ve lo que usamos
    // echo $_GET["nombre"];
    // echo ", te doy la bienvenida a mi pagina web, ";
    // echo "Te enviare unos voletines de subscripcion a ";
    // echo $_GET["e-mail"];

    $nombre = $_POST["nombre"];
    $email = $_POST["e-mail"];
    $comentario = $_POST['comentarios'];
    $genero = $_POST['genero'];

    if (empty($nombre) || empty($email) || empty($comentario) || empty($genero)){
        echo "Falta algun dato importante";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)){
        echo "Error en el correo electronico";
    } else 
    {
        echo $nombre;
        echo ", te doy la bienvenida a mi pagina web, ";
        echo "Te enviare unos voletines de subscripcion a ";
        echo $email;
        echo "<br>Su comntario sobre esta pagina es: <br>";
        echo $comentario;
        echo "<br>Usted se clasifica con: <br>";
        echo $genero;
    }
?>