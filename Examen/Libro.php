<?php

// Aqui creamos la clase persona
class Libro {
// Aqui creamos la clase
    public $isbn;
    public $titulo;
    public $autor;
    public $ano_publicacion;

    

    // Aqui creamos su contructor
    public function __construct($isbn = "", $titulo = "", $autor = "", $ano_publicacion = ""){
        $this->isbn = $isbn;
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->ano_publicacion = $ano_publicacion;


        echo "ISBN: ".$this->isbn .
        "<br>Titulo: ".$this->titulo .
        "<br>Autor: ".$this->autor .
        "<br>Año de publicacion: ".$this->ano_publicacion;
    }

    // Aqui creamos su destructor 
    public function __destruct() {
        echo "Borrando datos del Libro: {$this->isbn} <br>";
    }

    // Esta seccion es para todos los set de Persona
    public function setIsbn($isbn) {
        $this->isbn = $isbn;
    }
    public function setTitulo($titulo) {
        $this->titulo = $titulo;
    }
    public function setAutor($autor) {
        $this->autor = $autor;
    }
    public function setAnoPublicacion($ano_publicacion) {
        $this->ano_publicacion = $ano_publicacion;
    }

    // Esta seccion es para todos lo get de Persona
    public function getIsbn() {
        return $this->isbn;
    }
    public function getTitulo() {
        return $this->titulo;
    }
    public function getAutor() {
        return $this->autor;
    }
    public function getAnoPublicacion() {
        return $this->ano_publicacion;
    }
}

// Aqui llamo a la clase Persona
$libro = new Libro();

// Y aqui asigno los datos
$libro->setIsbn("99999999R");
$libro->setTitulo("Buick 8");
$libro->setAutor("Steven King");
$libro->setAnoPublicacion("1986");

// Y por ultimo pido que me enseñe los datos
echo $libro->getIsbn();
echo $libro->getTitulo();
echo $libro->getAutor();
echo $libro->getAnoPublicacion();
?>