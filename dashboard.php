<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Principal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
        <h2>Dashboard de Control</h2>
        <div class="text-end">
            <span class="me-3 text-muted">Hola, <strong><?php echo $_SESSION['usuario']; ?></strong></span>
              <a href="cerrarSesion.php" class="btn btn-outline-danger btn-sm">Cerrar Sesión</a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100 text-center shadow-sm option-card">
                <div class="card-body">
                    <h5 class="card-title">Usuarios</h5>
                    <p class="card-text text-muted">Gestionar personal registrado.</p>
                    <button class="btn btn-sm btn-dark">Ver más</button>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 text-center shadow-sm option-card">
                <div class="card-body">
                    <h5 class="card-title">Ventas</h5>
                    <p class="card-text text-muted">Revisar ingresos del día.</p>
                    <button class="btn btn-sm btn-dark">Ver más</button>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 text-center shadow-sm option-card">
                <div class="card-body">
                    <h5 class="card-title">Ajustes</h5>
                    <p class="card-text text-muted">Configurar el sistema.</p>
                    <button class="btn btn-sm btn-dark">Ver más</button>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>