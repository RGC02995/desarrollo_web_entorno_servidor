<?php
require_once "conexion.php";

class ProductoDAO
{

    public static function obtenerTodos()
    {
        $conexion = Conexion::conectar();
        $sql = "SELECT * FROM producto";
        $stmt = $conexion->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function insertar($nombre, $descripcion, $precio, $stock, $imagen)
    {
        $conexion = Conexion::conectar();
        $sql = "INSERT INTO producto (nombre, descripcion, precio, stock, imagen)
                VALUES (:nombre, :descripcion, :precio, :stock, :imagen)";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([
            ":nombre" => $nombre,
            ":descripcion" => $descripcion,
            ":precio" => $precio,
            ":stock" => $stock,
            ":imagen" => $imagen
        ]);
    }

    public static function obtenerPorId($id)
    {
        $conexion = Conexion::conectar();
        $sql = "SELECT * FROM producto WHERE id_producto = :id";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([":id" => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function actualizar($id, $nombre, $descripcion, $precio, $stock, $imagen)
    {
        $conexion = Conexion::conectar();
        $sql = "UPDATE producto
                SET nombre = :nombre,
                    descripcion = :descripcion,
                    precio = :precio,
                    stock = :stock,
                    imagen = :imagen
                WHERE id_producto = :id";

        $stmt = $conexion->prepare($sql);
        $stmt->execute([
            ":id" => $id,
            ":nombre" => $nombre,
            ":descripcion" => $descripcion,
            ":precio" => $precio,
            ":stock" => $stock,
            ":imagen" => $imagen
        ]);
    }

    public static function eliminar($id)
    {
        $conexion = Conexion::conectar();
        $sql = "DELETE FROM producto WHERE id_producto = :id";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([":id" => $id]);
    }
}