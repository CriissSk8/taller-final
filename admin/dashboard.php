<?php
require_once '../config.php';

if (!isset($_SESSION['usuario_id']) || empty($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'admin') {
    header('Location: ../index.php', true, 302);
    exit();
}

$usuario_id = $_SESSION['usuario_id'];
$result = $conn->query("SELECT nombre FROM usuarios WHERE id = $usuario_id");
$usuario = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrador - Luxe Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <i class="fas fa-hotel"></i>
                Luxe Hotel - Admin
            </a>
            <div class="navbar-nav ms-auto">
                <span class="nav-link">
                    <i class="fas fa-user-circle"></i>
                    <?php echo $usuario['nombre']; ?>
                </span>
                <a class="nav-link" href="../auth/logout.php">
                    <i class="fas fa-sign-out-alt"></i>
                    Salir
                </a>
            </div>
        </div>
    </nav>

    <div class="admin-container">
        <div class="admin-header">
            <h2>Panel de Administración</h2>
            <p>Gestiona habitaciones, temporadas y reservas</p>
        </div>

        <div class="admin-tabs">
            <button class="admin-tab active" data-tab="habitaciones">
                <i class="fas fa-door-open"></i>
                <span>Habitaciones</span>
            </button>
            <button class="admin-tab" data-tab="temporadas">
                <i class="fas fa-calendar-alt"></i>
                <span>Temporadas</span>
            </button>
            <button class="admin-tab" data-tab="reservas">
                <i class="fas fa-book"></i>
                <span>Reservas</span>
            </button>
        </div>

        <div class="admin-content">
            <div class="admin-tab-content active" id="habitaciones">
                <div class="content-header">
                    <h3>Gestión de Habitaciones</h3>
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalHabitacion">
                        <i class="fas fa-plus"></i> Nueva Habitación
                    </button>
                </div>
                <div class="habitaciones-grid" id="listaHabitaciones"></div>
            </div>

            <div class="admin-tab-content" id="temporadas">
                <div class="content-header">
                    <h3>Gestión de Temporadas</h3>
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTemporada">
                        <i class="fas fa-plus"></i> Nueva Temporada
                    </button>
                </div>
                <div class="temporadas-container" id="listaTemporadas"></div>
            </div>

            <div class="admin-tab-content" id="reservas">
                <div class="content-header">
                    <h3>Reservas del Hotel</h3>
                </div>
                <div class="reservas-container" id="listaReservasAdmin"></div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalHabitacion" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-door-open"></i> Nueva Habitación
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formHabitacion" onsubmit="guardarHabitacion(event)">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Número</label>
                            <input type="text" class="form-control" id="numHabitacion" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tipo</label>
                            <select class="form-control" id="tipoHabitacion" required>
                                <option value="individual">Individual</option>
                                <option value="doble">Doble</option>
                                <option value="suite">Suite</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Capacidad</label>
                            <input type="number" class="form-control" id="capacidadHabitacion" min="1" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Precio Base</label>
                            <input type="number" class="form-control" id="precioHabitacion" step="0.01" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Descripción</label>
                            <textarea class="form-control" id="descripcionHabitacion" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalTemporada" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-calendar-alt"></i> Nueva Temporada
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formTemporada" onsubmit="guardarTemporada(event)">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="nombreTemporada" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Fecha Inicio</label>
                            <input type="date" class="form-control" id="fechaInicioTemporada" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Fecha Fin</label>
                            <input type="date" class="form-control" id="fechaFinTemporada" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Multiplicador (%)</label>
                            <input type="number" class="form-control" id="multiplicadorTemporada" step="0.01" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/admin-tabs.js"></script>
    <script src="../assets/js/admin.js"></script>
</body>
</html>
