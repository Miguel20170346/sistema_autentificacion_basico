<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login UDB</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="estilos.css">

</head>
<body>

    <div class="container d-flex justify-content-center align-items-center h-100">

        <div class="card login-card shadow-lg">

            <div class="login-header">
                <h3 class="mb-0"><i class="bi bi-university me-2"></i>Login UDB</h3>
            </div>

            <div class="card-body p-4">
                
                <?php if(isset($_GET['error'])): ?>
                    <div class="alert alert-danger d-flex align-items-center" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <div>
                            Credenciales incorrectas.
                        </div>
                    </div>
                <?php endif; ?>

                <form action="user.php" method="POST">
                    
                    <!-- Usuario -->
                    <div class="mb-3">
                        <label for="username" class="form-label">Usuario</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                            <input type="text" class="form-control" name="username" id="username" placeholder="Ingrese su usuario" required>
                        </div>
                    </div>

                    <!-- Contraseña -->
                    <div class="mb-4">
                        <label for="password" class="form-label">Contraseña</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control" name="password" id="password" placeholder="Ingrese su contraseña" required>
                        </div>
                    </div>

                    <!-- Botón enviar -->
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">
                            Entrar <i class="bi bi-arrow-right-short"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>