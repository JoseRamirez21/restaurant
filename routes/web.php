<?php
session_start();

$modulo = $_GET['modulo'] ?? null;

/* =========================
   🔐 AUTH
========================= */
if ($modulo === 'auth') {

    require_once BASE_PATH . '/app/controllers/AuthController.php';
    $controller = new AuthController();

    $action = $_GET['action'] ?? 'loginVista';

    if ($action === 'login') {
        $controller->login();
    } elseif ($action === 'logout') {
        $controller->logout();
    } else {
        $controller->loginVista();
    }
    exit;
}

/* =========================
   🔒 PROTECCIÓN GLOBAL
========================= */
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php?modulo=auth");
    exit;
}

/* =========================
   👤 ROL
========================= */
$rol = $_SESSION['usuario']['rol'] ?? null;

/* =========================
   🧠 AUTO REDIRECCIÓN
========================= */
if ($modulo === null) {

    $modulo = match($rol) {
        'mesero' => 'pedido',
        'cocina' => 'cocina',
        'caja'   => 'caja',
        'admin'  => 'admin',
        default  => 'pedido'
    };
}

/* =========================
   🔐 PERMISOS
========================= */
$permisos = [
    'pedido' => ['mesero', 'admin'],
    'cocina' => ['cocina', 'admin'],
    'caja'   => ['caja', 'admin'],
    'admin'  => ['admin']
];

if (isset($permisos[$modulo]) && !in_array($rol, $permisos[$modulo])) {
    die("❌ No tienes acceso a este módulo");
}

/* =========================
   📋 PEDIDOS
========================= */
if ($modulo === 'pedido') {

    require_once BASE_PATH . '/app/controllers/PedidoController.php';
    $controller = new PedidoController();

    $action = $_GET['action'] ?? 'crear';

    if ($action === 'guardar') {
        $controller->guardar();
    } else {
        $controller->crearVista();
    }
}

/* =========================
   🍳 COCINA
========================= */
elseif ($modulo === 'cocina') {

    require_once BASE_PATH . '/app/controllers/CocinaController.php';
    $controller = new CocinaController();

    $action = $_GET['action'] ?? 'index';

    if ($action === 'cambiar') {
        $controller->cambiarEstado();
    } else {
        $controller->index();
    }
}

/* =========================
   💰 CAJA
========================= */
elseif ($modulo === 'caja') {

    require_once BASE_PATH . '/app/controllers/CajaController.php';
    $controller = new CajaController();

    $action = $_GET['action'] ?? 'index';

    if ($action === 'pagar') {
        $controller->pagar();
    } else {
        $controller->index();
    }
}

/* =========================
   📊 ADMIN
========================= */
elseif ($modulo === 'admin') {

    require_once BASE_PATH . '/app/controllers/AdminController.php';
    $controller = new AdminController();
    $controller->index();
}