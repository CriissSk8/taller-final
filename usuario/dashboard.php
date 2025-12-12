<?php
require_once '../config.php';

if (!isset($_SESSION['usuario_id']) || empty($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'usuario') {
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
    <title>Mis Reservas - Luxe Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <i class="fas fa-hotel"></i>
                Luxe Hotel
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
            <h2>Reserva tu Habitación</h2>
            <p>Encuentra y reserva la habitación perfecta para tu estadía</p>
        </div>

        <div class="admin-tabs">
            <button class="admin-tab active" data-tab="buscar">
                <i class="fas fa-search"></i>
                <span>Buscar Habitaciones</span>
            </button>
            <button class="admin-tab" data-tab="reservas">
                <i class="fas fa-book"></i>
                <span>Mis Reservas</span>
            </button>
        </div>

        <div class="admin-content">
            <div class="admin-tab-content active" id="buscar">
                <div class="search-form-container">
                    <form id="formBusqueda" class="search-form">
                        <div class="search-row">
                            <div class="search-field">
                                <label class="form-label">Fecha de Entrada</label>
                                <input type="date" class="form-control" id="fechaEntrada" required>
                            </div>
                            <div class="search-field">
                                <label class="form-label">Fecha de Salida</label>
                                <input type="date" class="form-control" id="fechaSalida" required>
                            </div>
                            <div class="search-field">
                                <label class="form-label">Tipo de Habitación</label>
                                <select class="form-control" id="tipoHabitacion">
                                    <option value="">Todas</option>
                                    <option value="individual">Individual</option>
                                    <option value="doble">Doble</option>
                                    <option value="suite">Suite</option>
                                </select>
                            </div>
                            <div class="search-field search-button">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-search"></i> Buscar
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="habitaciones-grid" id="habitacionesDisponibles"></div>
            </div>

            <div class="admin-tab-content" id="reservas">
                <div class="content-header">
                    <h3>Mis Reservas</h3>
                </div>
                <div class="reservas-container" id="misReservas"></div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalReserva" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-calendar-check"></i> Nueva Reserva
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formReserva" onsubmit="confirmarReserva(event)">
                    <div class="modal-body">
                        <input type="hidden" id="habitacionId" name="habitacion_id">
                        <input type="hidden" id="fechaEntradaReserva" name="fecha_entrada">
                        <input type="hidden" id="fechaSalidaReserva" name="fecha_salida">
                        
                        <div class="mb-3">
                            <h6>Habitación: <span id="habitacionSeleccionada"></span></h6>
                            <p>Precio por noche: $<span id="precioNoche"></span></p>
                        </div>
                        <hr>
                        <h6>Huéspedes</h6>
                        <div id="listaHuespedes"></div>
                        <button type="button" class="btn btn-sm btn-secondary mt-2" onclick="agregarHuesped()">+ Agregar Huésped</button>
                        <hr>
                        <div class="mb-3">
                            <label class="form-label">Notas Especiales</label>
                            <textarea class="form-control" name="notas" rows="3"></textarea>
                        </div>
                        <div class="alert alert-info">
                            Total: $<span id="totalReserva">0</span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Confirmar Reserva</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/admin-tabs.js"></script>
    <script src="../assets/js/usuario.js"></script>
</body>
</html>
