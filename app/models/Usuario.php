<?php
require_once BASE_PATH . '/config/conexion.php';

class Usuario {

    public static function login($usuario, $password) {
        global $conexion;

        $sql = "SELECT u.*, r.nombre AS rol
                FROM usuarios u
                JOIN roles r ON u.id_rol = r.id_rol
                WHERE u.usuario = ? AND u.password = ?";

        $stmt = $conexion->prepare($sql);
        $stmt->execute([$usuario, $password]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}