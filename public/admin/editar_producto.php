<?php
session_start();
if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "admin") {
    header("Location: ../login.php");
    exit;
}

require_once "../../data/ProductoDAO.php";

$error = "";

// Obtener id
$id = $_GET["id"] ?? null;
if (!$id) {
    header("Location: productos.php");
    exit;
}

$producto = ProductoDAO::obtenerPorId($id);
if (!$producto) {
    header("Location: productos.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"] ?? "");
    $descripcion = trim($_POST["descripcion"] ?? "");
    $precio = $_POST["precio"] ?? "0";
    $stock = $_POST["stock"] ?? "0";

    if ($nombre === "" || !is_numeric($precio) || !is_numeric($stock)) {
        $error = "Rellena nombre, precio y stock correctamente.";
    } else {
        $imagenNombre = $producto["imagen"]; // por defecto, la existente

        // Si suben nueva imagen, la procesamos y borramos la antigua
        if (isset($_FILES["imagen"]) && $_FILES["imagen"]["error"] !== UPLOAD_ERR_NO_FILE) {
            $file = $_FILES["imagen"];
            $allowed = ["image/jpeg", "image/png", "image/gif"];
            if (!in_array($file["type"], $allowed)) {
                $error = "Tipo de imagen no permitido. Usa JPG, PNG o GIF.";
            } elseif ($file["size"] > 2 * 1024 * 1024) {
                $error = "Imagen demasiado grande (máx 2MB).";
            } else {
                $ext = pathinfo($file["name"], PATHINFO_EXTENSION);
                $nuevoNombre = uniqid("img_") . "." . $ext;
                $destino = __DIR__ . "/../imagenes/" . $nuevoNombre;
                if (move_uploaded_file($file["tmp_name"], $destino)) {
                    // borrar la imagen anterior si existía
                    if (!empty($producto["imagen"]) && file_exists(__DIR__ . "/../imagenes/" . $producto["imagen"])) {
                        @unlink(__DIR__ . "/../imagenes/" . $producto["imagen"]);
                    }
                    $imagenNombre = $nuevoNombre;
                } else {
                    $error = "Error al subir la nueva imagen.";
                }
            }
        }

        if ($error === "") {
            ProductoDAO::actualizar($id, $nombre, $descripcion, $precio, $stock, $imagenNombre);
            header("Location: productos.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Editar Producto</title>
</head>

<body>
    <h2>Editar Producto</h2>
    <p><a href="productos.php">Volver a productos</a></p>

    <?php if ($error): ?>
        <p style="color:red"><?= htmlentities($error) ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        Nombre:<br>
        <input type="text" name="nombre" required value="<?= htmlentities($producto['nombre']) ?>"><br><br>

        Descripción:<br>
        <textarea name="descripcion"><?= htmlentities($producto['descripcion']) ?></textarea><br><br>

        Precio:<br>
        <input type="number" step="0.01" name="precio" required
            value="<?= htmlentities($producto['precio']) ?>"><br><br>

        Stock:<br>
        <input type="number" name="stock" required value="<?= htmlentities($producto['stock']) ?>"><br><br>

        Imagen actual:<br>
        <?php if ($producto['imagen']): ?>
            <img src="../imagenes/<?= htmlentities($producto['imagen']) ?>" width="120"><br>
        <?php else: ?>
            (No hay imagen)<br>
        <?php endif; ?>
        Cambiar imagen (opcional):<br>
        <input type="file" name="imagen" accept="image/*"><br><br>

        <button type="submit">Guardar cambios</button>
    </form>
</body>

</html>