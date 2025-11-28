<?php
session_start();
require_once "../data/UsuarioDAO.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"] ?? "";
    $password = $_POST["password"] ?? "";

    // Buscar usuario por email
    $usuario = UsuarioDAO::obtenerPorEmail($email);

    // Verificar credenciales
    if ($usuario && password_verify($password, $usuario["password"])) {

        // Guardar datos en sesión
        $_SESSION["id_usuario"] = $usuario["id_usuario"];
        $_SESSION["rol"] = $usuario["rol"];
        $_SESSION["nombre"] = $usuario["nombre"];

        // Redirigir según el rol
        if ($usuario["rol"] === "admin") {
            header("Location: /tienda/public/admin/productos.php");
        } else {
            header("Location: /tienda/public/cliente/tienda.php");
        }
        exit;

    } else {
        $error = "Usuario o contraseña incorrectos";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Login</title>
</head>

<body>

    <h2>Iniciar Sesión</h2>

    <form method="POST" action="login.php">
        Email: <br>
        <input type="email" name="email" required><br><br>

        Contraseña: <br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Entrar</button>
    </form>

    <?php if ($error): ?>
        <p style="color:red"><?= $error ?></p>
    <?php endif; ?>

</body>

</html>