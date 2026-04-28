<?php require BASE_PATH . '/app/views/layouts/menu.php'; ?>

<h2 class="mb-4">🍳 Panel de Cocina</h2>

<div class="row">

<!-- 🔴 PENDIENTES -->
<div class="col-md-6">
    <h4 class="text-danger">Pendientes</h4>

    <?php foreach ($pedidos as $p): ?>
        <?php if ($p['estado'] == 'pendiente'): ?>
            <div class="card-custom mb-3 border border-danger">

                <h5>
                    <?php if ($p['tipo_pedido'] == 'para_llevar'): ?>
    🥡 Para llevar (taper)
<?php else: ?>
    🍽 Mesa <?= $p['mesa'] ?>
<?php endif; ?>
                </h5>

                <!-- 🔥 TIPO DE SERVICIO -->
                <p>
                    Servir en:
                    <strong>
                        <?= $p['tipo_pedido'] == 'mesa' ? '🍽 Plato' : '🥡 Taper' ?>
                    </strong>
                </p>

                <ul>
                    <?php 
                        $detalles = Pedido::obtenerDetalle($p['id_pedido']);
                        foreach ($detalles as $d):
                    ?>
                        <li><?= $d['cantidad'] ?> x <?= $d['nombre'] ?></li>
                    <?php endforeach; ?>
                </ul>

                <a class="btn btn-warning w-100"
                   href="index.php?modulo=cocina&action=cambiar&id=<?= $p['id_pedido'] ?>&estado=preparando">
                   🔄 Iniciar
                </a>

            </div>
        <?php endif; ?>
    <?php endforeach; ?>
</div>

<!-- 🟡 PREPARANDO -->
<div class="col-md-6">
    <h4 class="text-warning">Preparando</h4>

    <?php foreach ($pedidos as $p): ?>
        <?php if ($p['estado'] == 'preparando'): ?>
            <div class="card-custom mb-3 border border-warning">

                <h5>
                    <?php if ($p['tipo_pedido'] == 'mesa'): ?>
                        🪑 Mesa <?= $p['mesa'] ?>
                    <?php else: ?>
                        🍱 Para llevar
                    <?php endif; ?>
                </h5>

                <!-- 🔥 TIPO DE SERVICIO -->
                <p>
                    Servir en:
                    <strong>
                        <?= $p['tipo_pedido'] == 'mesa' ? '🍽 Plato' : '🥡 Taper' ?>
                    </strong>
                </p>

                <ul>
                    <?php 
                        $detalles = Pedido::obtenerDetalle($p['id_pedido']);
                        foreach ($detalles as $d):
                    ?>
                        <li><?= $d['cantidad'] ?> x <?= $d['nombre'] ?></li>
                    <?php endforeach; ?>
                </ul>

                <a class="btn btn-success w-100"
                   href="index.php?modulo=cocina&action=cambiar&id=<?= $p['id_pedido'] ?>&estado=listo">
                   ✅ Listo
                </a>

            </div>
        <?php endif; ?>
    <?php endforeach; ?>
</div>

</div>

</div>

<!-- 🔥 SCRIPT PRO -->
<script>
let pedidosPrevios = <?= count($pedidos) ?>;

setInterval(() => {
    fetch("index.php?modulo=cocina")
        .then(res => res.text())
        .then(html => {

            const parser = new DOMParser();
            const newDoc = parser.parseFromString(html, "text/html");

            const nuevos = newDoc.querySelectorAll(".card-custom").length;

            if (nuevos > pedidosPrevios) {
                mostrarNotificacion("Nuevo pedido 🔥");
                sonarPedido();
            }

            pedidosPrevios = nuevos;

            document.querySelector(".container").innerHTML =
                newDoc.querySelector(".container").innerHTML;
        });

}, 4000);
</script>

<style>
.card-custom {
    transition: 0.3s;
}

.card-custom:hover {
    transform: scale(1.03);
}

ul {
    padding-left: 15px;
}
</style>

</body>
</html>