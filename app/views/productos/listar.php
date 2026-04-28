<?php require BASE_PATH . '/app/views/layouts/menu.php'; ?>

<h2 class="mb-4">🧾 Nuevo Pedido</h2>

<form method="POST" action="index.php?modulo=pedido&action=guardar" id="formPedido">
<!-- TIPO -->
<div class="card-custom mb-3">
    <label>Tipo de Pedido:</label>
    <select name="tipo_pedido" id="tipo_pedido" class="form-select" onchange="toggleMesa()">
        <option value="mesa">🪑 Mesa</option>
        <option value="para_llevar">🍱 Para llevar</option>
    </select>
</div>

<!-- MESA -->
<div class="card-custom mb-3" id="mesa_box">
    <label>Mesa:</label>
    <select name="mesa" class="form-select">
        <?php foreach ($mesas as $m): ?>
            <option value="<?= $m['id_mesa'] ?>">
                Mesa <?= $m['numero'] ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>

<!-- PRODUCTOS -->
<div class="row">

<?php foreach ($productos as $p): ?>
    <div class="col-md-3">
        <div class="card-custom producto-card">

            <h5><?= $p['nombre'] ?></h5>
            <p>S/ <?= number_format($p['precio'],2) ?></p>

            <input type="checkbox" name="productos[]" value="<?= $p['id_producto'] ?>" class="check-producto" hidden>

            <input type="number"
                   name="cantidades[<?= $p['id_producto'] ?>]"
                   value="1"
                   min="1"
                   class="form-control mt-2">

        </div>
    </div>
<?php endforeach; ?>

</div>

<br>
<button class="btn btn-info btn-glow w-100">Enviar Pedido 🚀</button>

</form>

<script>
function toggleMesa() {
    let tipo = document.getElementById("tipo_pedido").value;
    document.getElementById("mesa_box").style.display =
        (tipo === "para_llevar") ? "none" : "block";
}

toggleMesa();
</script>