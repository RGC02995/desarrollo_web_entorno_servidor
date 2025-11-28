<?php
require_once "conexion.php";

class UsuarioDAO
{

    public static function crearUsuario($nombre, $email, $password, $rol)
    {
        $sql = "INSERT INTO usuario (nombre, email, password, rol)
                VALUES (:nombre, :email, :password, :rol)";
        $conexion = Conexion::conectar();
        $stmt = $conexion->prepare($sql);
        $stmt->execute([
            ":nombre" => $nombre,
            ":email" => $email,
            ":password" => password_hash($password, PASSWORD_DEFAULT),
            ":rol" => $rol
        ]);
    }

    public static function obtenerPorEmail($email)
    {
        $sql = "SELECT * FROM usuario WHERE email = :email";
        $conexion = Conexion::conectar();
        $stmt = $conexion->prepare($sql);
        $stmt->execute([":email" => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}