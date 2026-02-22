<?php
session_start();

if (!isset($_SESSION['Usuario'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Control</title>
    

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card-option {
            transition: transform 0.3s;
            cursor: pointer;
        }
        .card-option:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .icon-box {
            font-size: 2rem;
            color: #0d6efd;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

    <!-- Barra -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <i class="bi bi-speedometer2 me-2"></i>MiSistema
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <span class="nav-link text-white">
                            Hola, <strong><?php echo htmlspecialchars($_SESSION['Usuario']); ?></strong>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-danger btn-sm text-white ms-2 px-3" href="login.php" role="button">
                            <i class="bi bi-box-arrow-right"></i> Salir
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        
        <!-- Mensaje de Bienvenida -->
        <div class="row justify-content-center mb-5">
            <div class="col-md-8 text-center">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <h1 class="display-6 fw-bold text-primary">Bienvenido</h1>
                        <p class="lead text-muted">Has iniciado sesión exitosamente.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Opciones (Grid) -->
        <div class="row g-4">
            <!-- Opción 1: Perfil -->
            <div class="col-md-4">
                <div class="card card-option h-100 text-center border-0 shadow-sm">
                    <div class="card-body">
                        <div class="icon-box"><i class="bi bi-person-circle"></i></div>
                        <h3 class="h5 card-title">Perfil</h3>
                        <a href="#" class="btn btn-outline-primary btn-sm">Ir a Perfil</a>
                    </div>
                </div>
            </div>

            <!-- Opción 2: Configuración -->
            <div class="col-md-4">
                <div class="card card-option h-100 text-center border-0 shadow-sm">
                    <div class="card-body">
                        <div class="icon-box"><i class="bi bi-gear-fill"></i></div>
                        <h3 class="h5 card-title">Configuración</h3>                   
                        <a href="#" class="btn btn-outline-primary btn-sm">Configurar</a>
                    </div>
                </div>
            </div>

            <!-- Opción 3: Reportes -->
            <div class="col-md-4">
                <div class="card card-option h-100 text-center border-0 shadow-sm">
                    <div class="card-body">
                        <div class="icon-box"><i class="bi bi-file-earmark-bar-graph"></i></div>
                        <h3 class="h5 card-title">Reportes</h3>
                        <a href="#" class="btn btn-outline-primary btn-sm">Ver Reportes</a>
                    </div>
                </div>
            </div>
        </div>

    </div>

  
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>