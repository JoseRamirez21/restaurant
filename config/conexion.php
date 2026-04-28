<?php
$host = "localhost";
$db = "restaurant";
$user = "root";
$pass = "";

try {
    $conexion = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // echo "Conectado correctamente";
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>