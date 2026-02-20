<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4">
        <h2>Bienvenido, <?php echo $_SESSION["usuario"]; ?> 👋</h2>
        <p>Has iniciado sesión correctamente.</p>

        <a href="logout.php" class="btn btn-danger">Cerrar sesión</a>
    </div>
</div>

</body>
</html>