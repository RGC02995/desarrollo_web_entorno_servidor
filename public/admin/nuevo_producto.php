<?php
session_start();
if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "admin") {
    header("Location: ../login.php");
    exit;
}

require_once "../../data/ProductoDAO.php";

$error = "";
$ok = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"] ?? "");
    $descripcion = trim($_POST["descripcion"] ?? "");
    $precio = $_POST["precio"] ?? "0";
    $stock = $_POST["stock"] ?? "0";

    // Validaciones básicas
    if ($nombre === "" || !is_numeric($precio) || !is_numeric($stock)) {
        $error = "Rellena nombre, precio y stock correctamente.";
    } else {
        // Manejo de la imagen
        $imagenNombre = null;
        if (isset($_FILES["imagen"]) && $_FILES["imagen"]["error"] !== UPLOAD_ERR_NO_FILE) {
            $file = $_FILES["imagen"];
            // Validaciones de tipo y tamaño
            $allowed = ["image/jpeg", "image/png", "image/gif"];
            if (!in_array($file["type"], $allowed)) {
                $error = "Tipo de imagen no permitido. Usa JPG, PNG o GIF.";
            } elseif ($file["size"] > 2 * 1024 * 1024) {
                $error = "Imagen demasiado grande (máx 2MB).";
            } else {
                $ext = pathinfo($file["name"], PATHINFO_EXTENSION);
                $imagenNombre = uniqid("img_") . "." . $ext;
                $destino = __DIR__ . "/../imagenes/" . $imagenNombre;
                if (!move_uploaded_file($file["tmp_name"], $destino)) {
                    $error = "Error al subir la imagen.";
                }
            }
        }

        if ($error === "") {
            ProductoDAO::insertar($nombre, $descripcion, $precio, $stock, $imagenNombre);
            $ok = "Producto creado correctamente.";
            // Redirigir a la lista (descomenta si prefieres redirigir)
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
    <title>Nuevo Producto</title>
</head>

<body>
    <h2>Añadir Producto</h2>
    <p><a href="productos.php">Volver a productos</a></p>

    <?php if ($error): ?>
        <p style="color:red"><?= htmlentities($error) ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        Nombre:<br>
        <input type="text" name="nombre" required><br><br>

        Descripción:<br>
        <textarea name="descripcion"></textarea><br><br>

        Precio:<br>
        <input type="number" step="0.01" name="precio" required><br><br>

        Stock:<br>
        <input type="number" name="stock" required><br><br>

        Imagen (JPG/PNG/GIF, máx 2MB):<br>
        <input type="file" name="imagen" accept="image/*"><br><br>

        <button type="submit">Crear producto</button>
    </form>
</body>

</html>