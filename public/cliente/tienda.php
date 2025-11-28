<?php
session_start();
require_once "../../data/ProductoDAO.php";

// Requiere estar logueado como cliente
if (!isset($_SESSION["rol"]) || ($_SESSION["rol"] !== "cliente" && $_SESSION["rol"] !== "admin")) {
    header("Location: ../login.php");
    exit;
}

$productos = ProductoDAO::obtenerTodos();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda Online</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <header>
        <div class="container header-content">
            <div class="logo">Tienda Online</div>
            <div class="user-nav">
                <span>Hola, <?= htmlentities($_SESSION['nombre']) ?></span>
                <a href="carrito.php" class="btn btn-primary">
                    Carrito (<?= isset($_SESSION['carrito']) ? array_sum($_SESSION['carrito']) : 0 ?>)
                </a>
                <a href="../logout.php" class="btn btn-danger" style="padding: 0.25rem 0.75rem; font-size: 0.8rem;">Salir</a>
            </div>
        </div>
    </header>

    <div class="container">
        <h2>Productos Disponibles</h2>
        
        <div class="product-grid">
            <?php foreach ($productos as $p): ?>
                <div class="card">
                    <?php if ($p['imagen']): ?>
                        <img src="../imagenes/<?= htmlentities($p['imagen']) ?>" class="card-image" alt="<?= htmlentities($p['nombre']) ?>">
                    <?php else: ?>
                        <div class="card-image" style="display: flex; align-items: center; justify-content: center; color: #cbd5e1;">
                            Sin Imagen
                        </div>
                    <?php endif; ?>
                    
                    <div class="card-body">
                        <h3 class="card-title"><?= htmlentities($p['nombre']) ?></h3>
                        <p class="card-text"><?= nl2br(htmlentities($p['descripcion'])) ?></p>
                        
                        <div class="flex justify-between items-center mt-4">
                            <span class="card-price"><?= number_format($p['precio'], 2) ?> €</span>
                            
                            <?php if ($p['stock'] > 0): ?>
                                <form method="POST" action="carrito.php" class="flex gap-2 items-center">
                                    <input type="hidden" name="action" value="add">
                                    <input type="hidden" name="id_producto" value="<?= $p['id_producto'] ?>">
                                    <input type="number" name="cantidad" value="1" min="1" max="<?= $p['stock'] ?>">
                                    <button type="submit" class="btn btn-primary">Añadir</button>
                                </form>
                            <?php else: ?>
                                <span class="badge badge-danger">Agotado</span>
                            <?php endif; ?>
                        </div>
                        <div style="font-size: 0.8rem; color: #64748b; margin-top: 0.5rem;">
                            Stock: <?= intval($p['stock']) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>

</html>