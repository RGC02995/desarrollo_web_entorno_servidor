<?php
session_start();
require_once "../../data/ProductoDAO.php";
require_once "../../data/PedidoDAO.php";

// Requiere estar logueado como cliente
if (!isset($_SESSION["rol"]) || ($_SESSION["rol"] !== "cliente" && $_SESSION["rol"] !== "admin")) {
    header("Location: ../login.php");
    exit;
}

// Inicializar carrito en sesión como array id_producto => cantidad
if (!isset($_SESSION['carrito']))
    $_SESSION['carrito'] = [];

// Procesar acciones: add (desde tienda), update, remove, checkout
$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id_producto']);
    $cant = max(1, intval($_POST['cantidad']));
    // sumar a la cantidad existente
    if (isset($_SESSION['carrito'][$id])) {
        $_SESSION['carrito'][$id] += $cant;
    } else {
        $_SESSION['carrito'][$id] = $cant;
    }
    header("Location: carrito.php");
    exit;
}

if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // Esperamos un array cantidades[id] = cantidad
    $cantidades = $_POST['cantidades'] ?? [];
    foreach ($cantidades as $id => $c) {
        $id = intval($id);
        $c = max(0, intval($c));
        if ($c <= 0) {
            unset($_SESSION['carrito'][$id]);
        } else {
            $_SESSION['carrito'][$id] = $c;
        }
    }
    header("Location: carrito.php");
    exit;
}

if ($action === 'remove') {
    $id = intval($_GET['id'] ?? 0);
    unset($_SESSION['carrito'][$id]);
    header("Location: carrito.php");
    exit;
}

if ($action === 'checkout' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // preparar lineas con precios actuales comprobando stock
    $lineas = [];
    $productosEnCarrito = $_SESSION['carrito'] ?? [];
    if (empty($productosEnCarrito)) {
        $error = "Carrito vacío.";
    } else {
        $error = "";
        foreach ($productosEnCarrito as $id => $cantidad) {
            $prod = ProductoDAO::obtenerPorId($id);
            if (!$prod) {
                $error = "Producto no encontrado (id $id)";
                break;
            }
            if ($prod['stock'] < $cantidad) {
                $error = "Stock insuficiente para {$prod['nombre']}";
                break;
            }
            $lineas[] = [
                'id_producto' => $id,
                'cantidad' => $cantidad,
                'precio_unitario' => $prod['precio']
            ];
        }

        if ($error === "") {
            try {
                $id_usuario = $_SESSION['id_usuario'];
                $id_pedido = PedidoDAO::crearPedidoConLineas($id_usuario, $lineas);
                // Vaciar carrito
                unset($_SESSION['carrito']);
                // Redirigir a confirmación
                header("Location: pedido_confirmado.php?id=" . $id_pedido);
                exit;
            } catch (Exception $e) {
                $error = "Error al procesar el pedido: " . $e->getMessage();
            }
        }
    }
    // si hay error, se mostrará más abajo
}

// Construir vista: productos en carrito
$detalle = [];
$total = 0.0;
foreach ($_SESSION['carrito'] as $id => $cant) {
    $prod = ProductoDAO::obtenerPorId($id);
    if (!$prod)
        continue;
    $sub = $prod['precio'] * $cant;
    $detalle[] = [
        'producto' => $prod,
        'cantidad' => $cant,
        'subtotal' => $sub
    ];
    $total += $sub;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <header>
        <div class="container header-content">
            <div class="logo">Tienda Online</div>
            <div class="user-nav">
                <span>Hola, <?= htmlentities($_SESSION['nombre']) ?></span>
                <a href="tienda.php" class="btn btn-primary" style="background-color: transparent; border: 1px solid var(--primary-color); color: var(--primary-color);">
                    Seguir Comprando
                </a>
                <a href="../logout.php" class="btn btn-danger" style="padding: 0.25rem 0.75rem; font-size: 0.8rem;">Salir</a>
            </div>
        </div>
    </header>

    <div class="container">
        <h2>Tu Carrito</h2>

        <?php if (!empty($error)): ?>
            <div style="background-color: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
                <?= htmlentities($error) ?>
            </div>
        <?php endif; ?>

        <?php if (empty($detalle)): ?>
            <div class="card" style="padding: 3rem; text-align: center;">
                <p style="font-size: 1.2rem; color: var(--text-light); margin-bottom: 1.5rem;">Tu carrito está vacío.</p>
                <a href="tienda.php" class="btn btn-primary">Ir a la tienda</a>
            </div>
        <?php else: ?>
            <form method="POST" action="carrito.php">
                <input type="hidden" name="action" value="update">
                
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Precio</th>
                                <th>Cantidad</th>
                                <th>Subtotal</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($detalle as $d):
                                $p = $d['producto']; ?>
                                <tr>
                                    <td>
                                        <div style="font-weight: 500;"><?= htmlentities($p['nombre']) ?></div>
                                    </td>
                                    <td><?= number_format($p['precio'], 2) ?> €</td>
                                    <td>
                                        <input type="number" name="cantidades[<?= $p['id_producto'] ?>]" value="<?= $d['cantidad'] ?>"
                                            min="0" max="<?= $p['stock'] ?>">
                                    </td>
                                    <td style="font-weight: 600;"><?= number_format($d['subtotal'], 2) ?> €</td>
                                    <td>
                                        <a href="carrito.php?action=remove&id=<?= $p['id_producto'] ?>" style="color: var(--danger-color); font-size: 0.9rem;">
                                            Eliminar
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="flex justify-between items-center mt-4" style="background-color: var(--surface-color); padding: 1.5rem; border-radius: var(--radius); box-shadow: var(--shadow-sm);">
                    <div style="font-size: 1.25rem;">
                        Total: <strong style="color: var(--primary-color);"><?= number_format($total, 2) ?> €</strong>
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="btn" style="background-color: var(--secondary-color); color: white;">Actualizar Cantidades</button>
                    </div>
                </div>
            </form>

            <form method="POST" action="carrito.php" style="margin-top: 2rem; text-align: right;">
                <input type="hidden" name="action" value="checkout">
                <button type="submit" class="btn btn-primary" style="font-size: 1.1rem; padding: 0.75rem 2rem;">
                    Confirmar Compra
                </button>
            </form>
        <?php endif; ?>
    </div>
</body>

</html>