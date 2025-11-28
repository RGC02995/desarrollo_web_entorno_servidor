<?php
session_start();
require_once "../../data/PedidoDAO.php";

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../login.php");
    exit;
}

$id = intval($_GET['id'] ?? 0);
if (!$id) {
    echo "ID de pedido no válido";
    exit;
}

$pedido = PedidoDAO::obtenerPedidoConLineas($id);
if (!$pedido) {
    echo "Pedido no encontrado";
    exit;
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Pedido confirmado</title>
</head>

<body>
    <h2>Pedido confirmado</h2>
    <p>ID pedido: <?= $pedido['id_pedido'] ?> | Fecha: <?= $pedido['fecha'] ?></p>
    <p>Cliente: <?= htmlentities($pedido['cliente_nombre']) ?> (<?= htmlentities($pedido['email']) ?>)</p>

    <table border="1" cellpadding="8">
        <tr>
            <th>Producto</th>
            <th>Cantidad</th>
            <th>Precio unitario</th>
            <th>Subtotal</th>
        </tr>
        <?php foreach ($pedido['lineas'] as $l): ?>
            <tr>
                <td><?= htmlentities($l['producto_nombre']) ?></td>
                <td><?= intval($l['cantidad']) ?></td>
                <td><?= number_format($l['precio_unitario'], 2) ?> €</td>
                <td><?= number_format($l['precio_unitario'] * $l['cantidad'], 2) ?> €</td>
            </tr>
        <?php endforeach; ?>
    </table>

    <p><strong>Total: <?= number_format($pedido['total'], 2) ?> €</strong></p>
    <p><a href="tienda.php">Volver a la tienda</a></p>
</body>

</html>