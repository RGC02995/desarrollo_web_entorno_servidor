<?php
session_start();
if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "admin") {
    header("Location: ../login.php");
    exit;
}

require_once "../../data/ProductoDAO.php";

$id = $_GET["id"] ?? null;
if (!$id) {
    header("Location: productos.php");
    exit;
}

// Intentar obtener producto para borrar imagen si existe
$producto = ProductoDAO::obtenerPorId($id);
if ($producto) {
    // borrar imagen si existe
    if (!empty($producto["imagen"]) && file_exists(__DIR__ . "/../imagenes/" . $producto["imagen"])) {
        @unlink(__DIR__ . "/../imagenes/" . $producto["imagen"]);
    }
    ProductoDAO::eliminar($id);
}

header("Location: productos.php");
exit;