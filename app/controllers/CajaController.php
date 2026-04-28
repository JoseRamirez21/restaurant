<?php
require_once BASE_PATH . '/app/models/Pedido.php';

class CajaController {

    public function index() {
        // 🔥 traer pedidos listos
        $pedidos = Pedido::obtenerListos();

        // 🔥 enviar a la vista
        require BASE_PATH . '/app/views/caja/index.php';
    }

    public function pagar() {
        $id = $_GET['id'];
        $metodo = $_POST['metodo'];

        Pedido::pagar($id, $metodo);

        header("Location: index.php?modulo=caja&pagado=1");
    }
}