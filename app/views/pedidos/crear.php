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
    <select name="mesa" class="form-select" id="mesa_select">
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

        <div class="card-custom text-center producto-card"
             onclick="toggleProducto(this)">

            <h5><?= $p['nombre'] ?></h5>
            <p class="text-info">S/ <?= number_format($p['precio'],2) ?></p>

            <!-- checkbox real -->
            <input type="checkbox"
                   name="productos[]"
                   value="<?= $p['id_producto'] ?>"
                   class="check-producto"
                   hidden>

            <!-- cantidad -->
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
<button class="btn btn-info btn-glow w-100">
    Enviar Pedido 🚀
</button>

</form>

<script>

// toggle producto correcto
function toggleProducto(card) {

    const check = card.querySelector(".check-producto");

    check.checked = !check.checked;

    if (check.checked) {
        card.classList.add("active");
        card.style.background = "#0ea5e9";
    } else {
        card.classList.remove("active");
        card.style.background = "#1e293b";
    }
}

// toggle mesa correcto
function toggleMesa() {
    let tipo = document.getElementById("tipo_pedido").value;
    let mesaBox = document.getElementById("mesa_box");
    let mesaSelect = document.getElementById("mesa_select");

    if (tipo === "para_llevar") {
        mesaBox.style.display = "none";
        mesaSelect.disabled = true;
    } else {
        mesaBox.style.display = "block";
        mesaSelect.disabled = false;
    }
}

// validar envío
document.getElementById("formPedido").addEventListener("submit", function(e) {

    const seleccionados = document.querySelectorAll(".check-producto:checked");

    if (seleccionados.length === 0) {
        e.preventDefault();
        mostrarNotificacion("Selecciona al menos un producto ⚠️");
    }
});

</script>

<style>
.producto-card {
    cursor: pointer;
    transition: 0.3s;
}

.producto-card:hover {
    transform: scale(1.05);
}

.producto-card.active {
    box-shadow: 0 0 15px #0ea5e9;
}
</style>

<script>
<?php if (isset($_GET['success'])): ?>
    mostrarNotificacion("Pedido enviado a cocina 🍳");
    sonarPedido();
<?php endif; ?>
</script>

</body>
</html>