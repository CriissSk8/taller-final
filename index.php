<?php
require_once 'config.php';

if (isset($_SESSION['usuario_id']) && !empty($_SESSION['usuario_id'])) {
    $usuario_id = $_SESSION['usuario_id'];
    $result = $conn->query("SELECT tipo FROM usuarios WHERE id = $usuario_id");
    
    if ($result && $result->num_rows > 0) {
        $usuario = $result->fetch_assoc();
        
        if ($usuario['tipo'] === 'admin') {
            header('Location: admin/dashboard.php', true, 302);
            exit();
        } else {
            header('Location: usuario/dashboard.php', true, 302);
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxe Hotel - Reservas Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-wrapper">
            <div class="auth-left">
                <div class="auth-brand">
                    <i class="fas fa-hotel"></i>
                    <h1>Luxe Hotel</h1>
                    <p>Experiencia de hospedaje premium</p>
                </div>
                <div class="auth-features">
                    <div class="feature">
                        <i class="fas fa-check-circle"></i>
                        <span>Reservas instantáneas</span>
                    </div>
                    <div class="feature">
                        <i class="fas fa-check-circle"></i>
                        <span>Mejores precios garantizados</span>
                    </div>
                    <div class="feature">
                        <i class="fas fa-check-circle"></i>
                        <span>Atención 24/7</span>
                    </div>
                </div>
            </div>

            <div class="auth-right">
                <div class="auth-form-container">
                    <div class="auth-tabs">
                        <button class="auth-tab active" data-tab="login">
                            <i class="fas fa-sign-in-alt"></i> Acceder
                        </button>
                        <button class="auth-tab" data-tab="registro">
                            <i class="fas fa-user-plus"></i> Registrarse
                        </button>
                    </div>

                    <div class="auth-content">
                        <div class="auth-tab-content active" id="login">
                            <?php if (isset($_SESSION['error'])): ?>
                                <div class="alert-custom alert-error">
                                    <i class="fas fa-exclamation-circle"></i>
                                    <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                                </div>
                            <?php endif; ?>
                            <form action="auth/login.php" method="POST" class="auth-form">
                                <div class="form-group">
                                    <label>Correo Electrónico</label>
                                    <div class="input-wrapper">
                                        <i class="fas fa-envelope"></i>
                                        <input type="email" name="email" placeholder="tu@email.com" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Contraseña</label>
                                    <div class="input-wrapper">
                                        <i class="fas fa-lock"></i>
                                        <input type="password" name="password" placeholder="••••••••" required>
                                    </div>
                                </div>
                                <button type="submit" class="btn-auth btn-primary">
                                    <span>Acceder</span>
                                    <i class="fas fa-arrow-right"></i>
                                </button>
                            </form>
                        </div>

                        <div class="auth-tab-content" id="registro">
                            <form action="auth/registro.php" method="POST" class="auth-form">
                                <div class="form-group">
                                    <label>Nombre Completo</label>
                                    <div class="input-wrapper">
                                        <i class="fas fa-user"></i>
                                        <input type="text" name="nombre" placeholder="Juan Pérez" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Correo Electrónico</label>
                                    <div class="input-wrapper">
                                        <i class="fas fa-envelope"></i>
                                        <input type="email" name="email" placeholder="tu@email.com" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Contraseña</label>
                                    <div class="input-wrapper">
                                        <i class="fas fa-lock"></i>
                                        <input type="password" name="password" placeholder="••••••••" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Teléfono</label>
                                    <div class="input-wrapper">
                                        <i class="fas fa-phone"></i>
                                        <input type="tel" name="telefono" placeholder="+34 600 000 000">
                                    </div>
                                </div>
                                <button type="submit" class="btn-auth btn-success">
                                    <span>Crear Cuenta</span>
                                    <i class="fas fa-arrow-right"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/auth.js"></script>
</body>
</html>
