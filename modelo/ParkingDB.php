<?php
require_once __DIR__ . "/../config/conexion.php";

class ParkingDB {

    private $pdo;
    private $totalPlazas;
    private $plazasOcupadas;

    public function __construct() {
        $this->pdo = Conexion::conectar();
        $this->cargarDatos();
    }

    private function cargarDatos() {
        $sql = "SELECT total_plazas, plazas_ocupadas FROM plazas_parking LIMIT 1";
        $stmt = $this->pdo->query($sql);
        $fila = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$fila) {
            $this->totalPlazas = 10;      
            $this->plazasOcupadas = 0;

            $sqlIns = "INSERT INTO plazas_parking (id, total_plazas, plazas_ocupadas)
                       VALUES (1, :t, :o)";
            $stmtIns = $this->pdo->prepare($sqlIns);
            $stmtIns->execute([
                ":t" => $this->totalPlazas,
                ":o" => $this->plazasOcupadas
            ]);
        } else {
            $this->totalPlazas   = $fila["total_plazas"];
            $this->plazasOcupadas = $fila["plazas_ocupadas"];
        }
    }

    public function hayPlazasLibres() {
        return $this->plazasOcupadas < $this->totalPlazas;
    }

    public function ocuparPlaza() {
        $this->plazasOcupadas++;

        $sql = "UPDATE plazas_parking 
                SET plazas_ocupadas = :po";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([":po" => $this->plazasOcupadas]);
    }

    public function getPlazasLibres() {
        return $this->totalPlazas - $this->plazasOcupadas;
    }
}
