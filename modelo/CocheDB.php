<?php
require_once __DIR__ . "/../config/conexion.php";
require_once "Coche.php";

class CocheDB {

    private $pdo;

    public function __construct() {
        $this->pdo = Conexion::conectar();
    }

    public function insertarCoche(Coche $coche) {
        $sql = "INSERT INTO coches (matricula, modelo, velocidad)
                VALUES (:m, :mod, :v)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ":m" => $coche->getMatricula(),
            ":mod" => $coche->getModelo(),
            ":v" => $coche->getVelocidad()
        ]);
    }

    public function listarCoches() {
        $sql = "SELECT * FROM coches";
        $stmt = $this->pdo->query($sql);
        $lista = [];

        while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $lista[] = new Coche($fila["matricula"], $fila["modelo"], $fila["velocidad"]);
        }

        return $lista;
    }

    public function buscarPorMatricula($matricula) {
        $sql = "SELECT * FROM coches WHERE matricula = :m";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([":m" => $matricula]);

        $fila = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($fila) {
            return new Coche(
                $fila["matricula"],
                $fila["modelo"],
                $fila["velocidad"]
            );
        }

        return null;
    }

    public function cambiarVelocidad($matricula, $velocidad) {
    $sql = "UPDATE coches SET velocidad = :v WHERE matricula = :m";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([
        ":v" => $velocidad,
        ":m" => $matricula
    ]);

    // Solo consideramos éxito si se ha modificado alguna fila
    return $stmt->rowCount() > 0;
    }

}
