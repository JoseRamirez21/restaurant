<?php
require_once BASE_PATH . '/app/models/Producto.php';

class ProductoController {

    public function listar() {
        $productos = Producto::obtenerTodos();
        require BASE_PATH . '/app/views/productos/listar.php';
    }
}