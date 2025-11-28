<?php
session_start();
require_once "../data/UsuarioDAO.php";

$error = "";
$ok = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST['nombre'] ?? "");
    $email = trim($_POST['email'] ?? "");
    $password = $_POST['password'] ?? "";
    $password2 = $_POST['password2'] ?? "";

    if ($nombre === "" || $email === "" || $password === "") {
        $error = "Rellena todos los campos obligatorios.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email no válido.";
    } elseif ($password !== $password2) {
        $error = "Las contraseñas no coinciden.";
    } else {
        // comprobar si ya existe
        $ex = UsuarioDAO::obtenerPorEmail($email);
        if ($ex) {
            $error = "Ya existe un usuario con ese email.";
        } else {
            // crear usuario con rol 'cliente'
            UsuarioDAO::crearUsuario($nombre, $email, $password, 'cliente');
            $ok = "Registro completado. Ahora puedes iniciar sesión.";
            // opcional: iniciar sesión automáticamente
            // $usuario = UsuarioDAO::obtenerPorEmail($email);
            // $_SESSION['id_usuario']=$usuario['id_usuario']; ...
        }
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Registro</title>
</head>

<body>
    <h2>Registro de Usuario</h2>
    <p><a href="login.php">Ir a login</a></p>

    <?php if ($error): ?>
        <p style="color:red"><?= htmlentities($error) ?></p>
    <?php endif; ?>
    <?php if ($ok): ?>
        <p style="color:green"><?= htmlentities($ok) ?></p>
    <?php endif; ?>

    <form method="POST" action="registro.php">
        Nombre:<br>
        <input type="text" name="nombre" required><br><br>

        Email:<br>
        <input type="email" name="email" required><br><br>

        Contraseña:<br>
        <input type="password" name="password" required><br><br>

        Repetir contraseña:<br>
        <input type="password" name="password2" required><br><br>

        <button type="submit">Registrar</button>
    </form>
</body>

</html>