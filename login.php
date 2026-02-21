<?php
session_start();

// Simulación de credenciales
$user_db = "admin";
$pass_db = "12345";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario_ingresado = $_POST['user'];
    $pass_ingresada = $_POST['pass'];

    if ($usuario_ingresado === $user_db && $pass_ingresada === $pass_db) {
        $_SESSION['usuario'] = $usuario_ingresado;
        header("Location: dashboard.php");
    } else {
        header("Location: index.php?error=1");
    }
    exit();
}
?>