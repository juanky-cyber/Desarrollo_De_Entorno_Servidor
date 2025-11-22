<?php

class Conexion {

    private static $pdo = null;

    public static function conectar() {
        if (self::$pdo === null) {
            $host = "localhost";
            $db   = "parking_db";
            $user = "root";
            $pass = "root";

            $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

            try {
                self::$pdo = new PDO($dsn, $user, $pass);
                self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("Error de conexión: " . $e->getMessage());
            }
        }

        return self::$pdo;
    }
}
