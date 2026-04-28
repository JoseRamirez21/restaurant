<?php

require_once BASE_PATH . '/app/models/Pedido.php';
require_once BASE_PATH . '/config/conexion.php';

class AdminController {

    public function index() {

        global $conexion;

        // 💰 ventas del día
        $stmt = $conexion->query("
            SELECT SUM(total) as ventas
            FROM pagos
            WHERE DATE(fecha) = CURDATE()
        ");
        $ventas = $stmt->fetch()['ventas'] ?? 0;

        // 🧾 pedidos totales
        $stmt = $conexion->query("SELECT COUNT(*) as total FROM pedidos");
        $totalPedidos = $stmt->fetch()['total'];

        // 🍳 pedidos por estado
        $stmt = $conexion->query("
            SELECT estado, COUNT(*) as cantidad
            FROM pedidos
            GROUP BY estado
        ");
        $estados = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // 🍱 pedidos para llevar
        $stmt = $conexion->query("
            SELECT COUNT(*) as total
            FROM pedidos
            WHERE tipo_pedido = 'para_llevar'
        ");
        $delivery = $stmt->fetch()['total'];

        require BASE_PATH . '/app/views/admin/dashboard.php';
    }
}