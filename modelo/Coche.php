<?php

class Coche {

    private $matricula;
    private $modelo;
    private $velocidad;

    public function __construct($matricula, $modelo, $velocidad = 0) {
        $this->matricula = $matricula;
        $this->modelo = $modelo;
        $this->velocidad = $velocidad;
    }

    public function getMatricula() { return $this->matricula; }
    public function getModelo()   { return $this->modelo; }
    public function getVelocidad(){ return $this->velocidad; }
}
