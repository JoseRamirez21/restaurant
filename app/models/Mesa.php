<?php
require_once BASE_PATH . '/config/conexion.php';

class Mesa {

    public static function obtenerTodas() {
        global $conexion;

        $sql = "SELECT * FROM mesas WHERE estado = 'libre'";
        $stmt = $conexion->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}