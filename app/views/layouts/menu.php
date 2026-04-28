<?php if (session_status() === PHP_SESSION_NONE) {
    session_start();
} ?>
<?php $rol = $_SESSION['usuario']['rol'] ?? ''; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Sistema Restaurante</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- 🎨 ESTILOS GLOBALES (TODOS LOS ROLES) -->
    <style>
        body {
            background: #0f172a;
            color: white;
        }

        .card-custom {
            background: #1e293b;
            border-radius: 15px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0 0 10px rgba(0,255,255,0.2);
        }

        .btn-glow {
            box-shadow: 0 0 10px rgba(0,255,255,0.6);
        }

        /* menú activo */
        .navbar a {
            margin-right: 10px;
        }

        .navbar a:hover {
            opacity: 0.8;
        }
    </style>
</head>

<body>

<!-- 🔥 NAVBAR DINÁMICO -->
<nav class="navbar navbar-dark bg-black px-4">
    <span class="navbar-brand">🍽 Sistema PRO</span>

    <div>

        <?php if (in_array($rol, ['mesero','admin'])): ?>
            <a href="index.php" class="btn btn-outline-light">Pedidos</a>
        <?php endif; ?>

        <?php if (in_array($rol, ['cocina','admin'])): ?>
            <a href="index.php?modulo=cocina" class="btn btn-warning">Cocina</a>
        <?php endif; ?>

        <?php if (in_array($rol, ['caja','admin'])): ?>
            <a href="index.php?modulo=caja" class="btn btn-success">Caja</a>
        <?php endif; ?>

        <a href="index.php?modulo=auth&action=logout" class="btn btn-danger">Salir</a>

    </div>
</nav>

<div class="container mt-4">
    <script>
function mostrarNotificacion(mensaje) {
    const div = document.createElement("div");
    div.innerText = mensaje;

    div.style.position = "fixed";
    div.style.top = "20px";
    div.style.right = "20px";
    div.style.background = "#22c55e";
    div.style.padding = "15px";
    div.style.borderRadius = "10px";
    div.style.color = "white";
    div.style.zIndex = "9999";
    div.style.boxShadow = "0 0 10px rgba(0,0,0,0.5)";

    document.body.appendChild(div);

    setTimeout(() => div.remove(), 3000);
}
</script>