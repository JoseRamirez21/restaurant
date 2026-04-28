<?php
require_once BASE_PATH . '/config/conexion.php';

class Pedido {

    /* =========================
       🧾 CREAR PEDIDO
    ========================= */
    public static function crearPedido($id_mesa, $tipo_pedido, $productos, $cantidades) {

        global $conexion;

        try {
            $conexion->beginTransaction();

            // 1️⃣ INSERT PEDIDO
            $sql = "INSERT INTO pedidos (id_mesa, tipo_pedido, id_usuario, estado)
                    VALUES (?, ?, 1, 'pendiente')";

            $stmt = $conexion->prepare($sql);
            $stmt->execute([$id_mesa, $tipo_pedido]);

            $id_pedido = $conexion->lastInsertId();

            // 2️⃣ DETALLE
            foreach ($productos as $id_producto) {

                $cantidad = $cantidades[$id_producto] ?? 0;
                if ($cantidad <= 0) continue;

                $sql = "INSERT INTO detalle_pedido
                        (id_pedido, id_producto, cantidad, precio)
                        VALUES (?, ?, ?, 
                        (SELECT precio FROM productos WHERE id_producto = ?))";

                $stmt = $conexion->prepare($sql);
                $stmt->execute([
                    $id_pedido,
                    $id_producto,
                    $cantidad,
                    $id_producto
                ]);
            }

            $conexion->commit();

        } catch (Exception $e) {
            $conexion->rollBack();
            throw $e;
        }
    }

    /* =========================
       🍳 COCINA
    ========================= */
    public static function obtenerPendientes() {

        global $conexion;

        $sql = "SELECT p.*, m.numero as mesa
                FROM pedidos p
                LEFT JOIN mesas m ON p.id_mesa = m.id_mesa
                WHERE p.estado IN ('pendiente','preparando')
                ORDER BY p.fecha ASC";

        $stmt = $conexion->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* =========================
       📋 DETALLE
    ========================= */
    public static function obtenerDetalle($id_pedido) {

        global $conexion;

        $sql = "SELECT dp.cantidad, pr.nombre
                FROM detalle_pedido dp
                JOIN productos pr ON dp.id_producto = pr.id_producto
                WHERE dp.id_pedido = ?";

        $stmt = $conexion->prepare($sql);
        $stmt->execute([$id_pedido]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* =========================
       🔄 CAMBIAR ESTADO
    ========================= */
    public static function cambiarEstado($id_pedido, $estado) {

        global $conexion;

        $sql = "UPDATE pedidos SET estado = ? WHERE id_pedido = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([$estado, $id_pedido]);
    }

    /* =========================
       💰 CAJA
    ========================= */
    public static function obtenerListos() {

        global $conexion;

        $sql = "SELECT p.*, m.numero as mesa
                FROM pedidos p
                LEFT JOIN mesas m ON p.id_mesa = m.id_mesa
                WHERE p.estado = 'listo'";

        $stmt = $conexion->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* =========================
       💵 TOTAL
    ========================= */
    public static function calcularTotal($id_pedido) {

        global $conexion;

        $sql = "SELECT SUM(cantidad * precio) as total
                FROM detalle_pedido
                WHERE id_pedido = ?";

        $stmt = $conexion->prepare($sql);
        $stmt->execute([$id_pedido]);

        $r = $stmt->fetch(PDO::FETCH_ASSOC);

        return $r['total'] ?? 0;
    }

    /* =========================
       💳 PAGAR
    ========================= */
    public static function pagar($id_pedido, $metodo) {

        global $conexion;

        try {
            $conexion->beginTransaction();

            $total = self::calcularTotal($id_pedido);

            // pago
            $sql = "INSERT INTO pagos (id_pedido, total, metodo_pago)
                    VALUES (?, ?, ?)";
            $stmt = $conexion->prepare($sql);
            $stmt->execute([$id_pedido, $total, $metodo]);

            // cerrar pedido
            $sql = "UPDATE pedidos SET estado = 'entregado' WHERE id_pedido = ?";
            $stmt = $conexion->prepare($sql);
            $stmt->execute([$id_pedido]);

            // liberar mesa
            $sql = "UPDATE mesas 
                    SET estado = 'libre'
                    WHERE id_mesa = (SELECT id_mesa FROM pedidos WHERE id_pedido = ?)";
            $stmt = $conexion->prepare($sql);
            $stmt->execute([$id_pedido]);

            $conexion->commit();

        } catch (Exception $e) {
            $conexion->rollBack();
            throw $e;
        }
    }
}