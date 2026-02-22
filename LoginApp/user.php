<?php
session_start();
$usuario = "admin";
$contrasena = "12345";
// Comprobar que los campos existen para evitar warnings
if (isset($_POST['username'], $_POST['password']) &&
    $_POST['username'] === $usuario && $_POST['password'] === $contrasena) {
    $_SESSION['Usuario'] = $usuario;
    header("Location: dashboard.php");
    exit();
} else {
    header("Location: login.php?error=1");
    exit();
}
?>