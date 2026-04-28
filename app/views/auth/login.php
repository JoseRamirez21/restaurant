<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark d-flex justify-content-center align-items-center" style="height:100vh;">

<form method="POST" action="index.php?modulo=auth&action=login"
      class="bg-light p-4 rounded" style="width:300px;">

    <h4 class="text-center">🔐 Restaurante Login</h4>

    <input type="text" name="usuario" class="form-control mb-2" placeholder="Usuario" required>
    <input type="password" name="password" class="form-control mb-2" placeholder="Contraseña" required>

    <button class="btn btn-success w-100">Entrar</button>

    <?php if (isset($_GET['error'])): ?>
        <p class="text-danger mt-2">Credenciales incorrectas</p>
    <?php endif; ?>

</form>

</body>
</html>