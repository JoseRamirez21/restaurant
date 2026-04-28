<?php require BASE_PATH . '/app/views/layouts/menu.php'; ?>

<h2>💰 Caja</h2>

<?php if (empty($pedidos)): ?>
    <div class="alert alert-info">No hay pedidos listos</div>
<?php endif; ?>

<div class="row">

<?php foreach ($pedidos as $p): ?>
    <div class="col-md-4">
        <div class="card-custom">

            <!-- 🔥 TIPO DE PEDIDO -->
            <h4>
        
                    
                <?php if ($p['tipo_pedido'] == 'mesa'): ?>
    🪑 Mesa <?= $p['mesa'] ?>
<?php else: ?>
    🍱 Para llevar
<?php endif; ?>

            <!-- 🧠 BADGE -->
            <span class="badge bg-info mb-2">
                <?= $p['tipo_pedido'] ?>
            </span>

            <!-- 💰 TOTAL -->
            <?php $total = Pedido::calcularTotal($p['id_pedido']); ?>

            <p class="text-success fs-5 fw-bold">
                Total: S/ <?= number_format($total,2) ?>
            </p>

            <!-- 💳 PAGO -->
            <form method="POST"
                  action="index.php?modulo=caja&action=pagar&id=<?= $p['id_pedido'] ?>">

                <select name="metodo" class="form-select mb-2">
                    <option value="efectivo">Efectivo</option>
                    <option value="yape">Yape</option>
                    <option value="plin">Plin</option>
                    <option value="tarjeta">Tarjeta</option>
                </select>

                <button class="btn btn-success w-100 btn-glow">
                    Cobrar 💳
                </button>
            </form>

        </div>
    </div>
<?php endforeach; ?>

</div>

</div>

<!-- 🔥 NOTIFICACIÓN -->
<script>
<?php if (isset($_GET['pagado'])): ?>
    mostrarNotificacion("Pago realizado 💰");
<?php endif; ?>
</script>

<style>
.card-custom {
    transition: 0.3s;
}

.card-custom:hover {
    transform: scale(1.03);
}
</style>

</body>
</html>