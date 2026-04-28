<?php
require_once BASE_PATH . '/app/models/Pedido.php';

class CocinaController {

    public function index() {
        $pedidos = Pedido::obtenerPendientes();
        require BASE_PATH . '/app/views/cocina/index.php';
    }

    public function cambiarEstado() {
        $id = $_GET['id'];
        $estado = $_GET['estado'];

        Pedido::cambiarEstado($id, $estado);

        header("Location: ?modulo=cocina");
    }
}