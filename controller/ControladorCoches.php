<?php
require_once __DIR__ . "/../modelo/CocheDB.php";
require_once __DIR__ . "/../modelo/ParkingDB.php";
require_once __DIR__ . "/../view/VistaCoches.php";


class ControladorCoches {

    private $cocheDB;
    private $parkingDB;
    private $vista;

    public function __construct() {
        $this->cocheDB = new CocheDB();
        $this->parkingDB = new ParkingDB();
        $this->vista = new VistaCoches();
    }

    // Método que contiene EXACTAMENTE lo que pide el ejercicio
    public function inicio() {

        // 1. Dar de alta coches nuevos
        $this->altaCoche("1111AAA", "BMW");
        $this->altaCoche("2222BBB", "Audi");
        $this->altaCoche("3333CCC", "Mercedes");

        // 2. Modificar velocidad de un coche concreto
        $this->cambiarVelocidad("2222BBB", 120);

        // 3. Mostrar velocidad del coche modificado
        $this->mostrarVelocidad("2222BBB");

        // 4. Visualizar listado con todos los coches
        $this->listar();

        // 5. Consultar cuántas plazas quedan libres
        $this->plazasLibres();
    }

    public function altaCoche($matricula, $modelo) {

        if (!$this->parkingDB->hayPlazasLibres()) {
            $this->vista->mensaje("Parking completo. No se puede registrar el coche.");
            return;
        }

        $coche = new Coche($matricula, $modelo);

        if ($this->cocheDB->insertarCoche($coche)) {
            $this->parkingDB->ocuparPlaza();
            $this->vista->mensaje("Coche registrado correctamente. Plazas libres: " . $this->parkingDB->getPlazasLibres());
        } else {
            $this->vista->mensaje("Error: la matrícula ya existe.");
        }
    }

    public function cambiarVelocidad($matricula, $velocidad) {
        if ($this->cocheDB->cambiarVelocidad($matricula, $velocidad)) {
            $this->vista->mensaje("Velocidad actualizada correctamente.");
        } else {
            $this->vista->mensaje("Error: no se encontró el coche.");
        }
    }

    public function mostrarVelocidad($matricula) {
        $coche = $this->cocheDB->buscarPorMatricula($matricula);
        if ($coche) {
            $this->vista->mostrarCoche($coche);
        } else {
            $this->vista->mensaje("El coche no existe.");
        }
    }

    public function listar() {
        $coches = $this->cocheDB->listarCoches();
        $this->vista->mostrarLista($coches);
    }

    public function plazasLibres() {
        $this->vista->mensaje("Plazas libres: " . $this->parkingDB->getPlazasLibres());
    }
}
