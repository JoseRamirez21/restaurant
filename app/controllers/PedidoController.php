<?php

require_once BASE_PATH . '/app/models/Pedido.php';
require_once BASE_PATH . '/app/models/Producto.php';
require_once BASE_PATH . '/app/models/Mesa.php';

class PedidoController {

    /* =========================
       🧾 VISTA CREAR PEDIDO
    ========================= */
    public function crearVista() {

        $productos = Producto::obtenerTodos();
        $mesas = Mesa::obtenerTodas();

        require BASE_PATH . '/app/views/pedidos/crear.php';
    }

    /* =========================
       💾 GUARDAR PEDIDO
    ========================= */
    public function guardar() {

        try {

            // 🧠 tipo de pedido
            $tipo_pedido = $_POST['tipo_pedido'] ?? 'mesa';

            // 🪑 mesa solo si aplica
            $id_mesa = null;

            if ($tipo_pedido === 'mesa') {
                $id_mesa = !empty($_POST['mesa']) ? $_POST['mesa'] : null;
            }

            // 🍽 productos
            $productos = $_POST['productos'] ?? [];
            $cantidades = $_POST['cantidades'] ?? [];

            // ⚠️ validación mínima
            if (empty($productos)) {
                header("Location: index.php?modulo=pedido&error=sin_productos");
                exit;
            }

            // ⚠️ si es mesa pero no eligió mesa
            if ($tipo_pedido === 'mesa' && empty($id_mesa)) {
                header("Location: index.php?modulo=pedido&error=sin_mesa");
                exit;
            }

            // 💾 guardar pedido
            Pedido::crearPedido($id_mesa, $tipo_pedido, $productos, $cantidades);

            // 🚀 éxito
            header("Location: index.php?modulo=pedido&success=1");
            exit;

        } catch (Exception $e) {

            // 🔥 error real
            header("Location: index.php?modulo=pedido&error=server");
            exit;
        }
    }
}