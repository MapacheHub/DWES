<?php

// Aqui creamos la clase persona
class Persona {
// Aqui creamos la clase
    public $dni;
    public $nombre;
    public $apellidos;
    public $sexo;
    public $nacionalidad;
    public $nacimiento;
    public $emision;
    public $validez;
    public $num_soporte;
    

    // Aqui creamos su contructor
    public function __construct($dni = "", $nombre = "", $apellidos = "", $sexo = "", $nacionalidad = "", $nacimiento = "", $emision = "", $validez = "", $num_soporte = ""){
        $this->dni = $dni;
        $this->nombre = $nombre;
        $this->apellidos = $apellidos;
        $this->sexo = $sexo;
        $this->nacionalidad = $nacionalidad;
        $this->nacimiento = $nacimiento;
        $this->emision = $emision;
        $this->validez = $validez;
        $this->num_soporte = $num_soporte;

        echo "DNI: ".$this->dni .
        "<br>Nombre: ".$this->nombre .
        "<br>Apellidos: ".$this->apellidos .
        "<br>Sexo: ".$this->sexo .
        "<br>Nacionalidad: ".$this->nacionalidad .
        "<br>Nacimiento: ".$this->nacimiento .
        "<br>Emision: ".$this->emision .
        "<br>Validez: ".$this->validez .
        "<br>Numero de soporte: ".$this->num_soporte;
    }

    // Aqui creamos su destructor 
    public function __destruct() {
        echo "Borrando datos de DNI: {$this->dni} <br>";
    }

    // Esta seccion es para todos los set de Persona
    public function setDni($dni) {
        $this->dni = $dni;
    }
    public function setNombre($nombre) {
        $this->nombre = $nombre;
    }
    public function setApellidos($apellidos) {
        $this->apellidos = $apellidos;
    }

    public function setSexo($sexo) {
        $this->sexo = $sexo;
    }
    public function setNacionalidad($nacionalidad) {
        $this->nacionalidad = $nacionalidad;
    }
    public function setNacimiento($nacimiento) {
        $this->nacimiento = $nacimiento;
    }
    public function setEmision($emision) {
        $this->emision = $emision;
    }
    public function setValidez($validez) {
        $this->validez = $validez;
    }
    public function setNum_soporte($num_soporte) {
        $this->num_soporte = $num_soporte;
    }

    // Esta seccion es para todos lo get de Persona
    public function getDni() {
        return $this->dni;
    }
    public function getNombre() {
        return $this->nombre;
    }
    public function getApellidos() {
        return $this->apellidos;
    }
    public function getSexo() {
        return $this->sexo;
    }
    public function getNacionalidad() {
        return $this->nacionalidad;
    }
    public function getNacimiento() {
        return $this->nacimiento;
    }
    public function getEmision() {
        return $this->emision;
    }
    public function getValidez() {
        return $this->validez;
    }
    public function getNum_soporte() {
        return $this->num_soporte;
    }
}

// Aqui llamo a la clase Persona
$persona = new Persona();

// Y aqui asigno los datos
$persona->setDni("99999999R");
$persona->setNombre("Carmen");
$persona->setApellidos("Española Española");
$persona->setSexo("F");
$persona->setNacionalidad("ESP");
$persona->setNacimiento("01/01/1980");
$persona->setEmision("02/06/2021");
$persona->setValidez("02/06/2031");
$persona->setNum_soporte("CAA000000");

// Y por ultimo pido que me enseñe los datos
echo $persona->getDni();
echo $persona->getNombre();
echo $persona->getApellidos();
echo $persona->getSexo();
echo $persona->getNacionalidad();
echo $persona->getNacimiento();
echo $persona->getEmision();
echo $persona->getValidez();
echo $persona->getNum_soporte();
?>