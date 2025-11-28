<?php
session_start();
require_once "../../data/ProductoDAO.php";

// Verificar que es admin
if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "admin") {
    header("Location: ../login.php");
    exit;
}

$productos = ProductoDAO::obtenerTodos();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Productos - Admin</title>
</head>

<body>

    <h2>Gestión de Productos</h2>
    <p>Bienvenido, <?= $_SESSION["nombre"] ?></p>

    <a href="nuevo_producto.php">Añadir nuevo producto</a>
    <br><br>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Imagen</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($productos as $p): ?>
            <tr>
                <td><?= $p["id_producto"] ?></td>
                <td><?= $p["nombre"] ?></td>
                <td><?= $p["precio"] ?> €</td>
                <td><?= $p["stock"] ?></td>
                <td>
                    <?php if ($p["imagen"]): ?>
                        <img src="../imagenes/<?= $p["imagen"] ?>" width="80">
                    <?php endif; ?>
                </td>
                <td>
                    <a href="editar_producto.php?id=<?= $p["id_producto"] ?>">Editar</a> |
                    <a href="eliminar_producto.php?id=<?= $p["id_producto"] ?>"
                        onclick="return confirm('¿Seguro que quieres borrar este producto?')">
                        Eliminar
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <br>
    <a href="../logout.php">Cerrar sesión</a>

</body>

</html>