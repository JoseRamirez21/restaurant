<?php require BASE_PATH . '/app/views/layouts/menu.php'; ?>

<h2>📊 Dashboard Admin</h2>

<div class="row">

<!-- 💰 ventas -->
<div class="col-md-3">
    <div class="card-custom text-center">
        <h3>💰 S/ <?= number_format($ventas,2) ?></h3>
        <p>Ventas del día</p>
    </div>
</div>

<!-- 🧾 pedidos -->
<div class="col-md-3">
    <div class="card-custom text-center">
        <h3>🧾 <?= $totalPedidos ?></h3>
        <p>Total pedidos</p>
    </div>
</div>

<!-- 🍱 delivery -->
<div class="col-md-3">
    <div class="card-custom text-center">
        <h3>🍱 <?= $delivery ?></h3>
        <p>Para llevar</p>
    </div>
</div>

<!-- 📦 estados -->
<div class="col-md-3">
    <div class="card-custom text-center">
        <h3>🍳 Cocina</h3>
        <p>En proceso</p>
    </div>
</div>

</div>

<hr>

<h4>📊 Estado de pedidos</h4>

<div class="row">

<?php foreach ($estados as $e): ?>
    <div class="col-md-3">
        <div class="card-custom text-center">
            <h4><?= $e['estado'] ?></h4>
            <p><?= $e['cantidad'] ?> pedidos</p>
        </div>
    </div>
<?php endforeach; ?>

</div>