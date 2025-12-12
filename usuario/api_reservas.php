<?php
require_once '../config.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'usuario') {
    http_response_code(403);
    exit();
}

header('Content-Type: application/json');

$usuario_id = $_SESSION['usuario_id'];
$action = $_GET['action'] ?? '';

if ($action === 'crear') {
    $habitacion_id = intval($_POST['habitacion_id']);
    $fecha_entrada = $conn->real_escape_string($_POST['fecha_entrada']);
    $fecha_salida = $conn->real_escape_string($_POST['fecha_salida']);
    $notas = $conn->real_escape_string($_POST['notas'] ?? '');
    
    $hab_result = $conn->query("SELECT precio_base FROM habitaciones WHERE id = $habitacion_id");
    $hab = $hab_result->fetch_assoc();
    $precio_base = $hab['precio_base'];
    
    $entrada = new DateTime($fecha_entrada);
    $salida = new DateTime($fecha_salida);
    $dias = $entrada->diff($salida)->days;
    
    $precio_total = 0;
    $fecha_actual = clone $entrada;
    
    while ($fecha_actual < $salida) {
        $fecha_str = $fecha_actual->format('Y-m-d');
        $temp_result = $conn->query("SELECT multiplicador FROM temporadas 
                                     WHERE '$fecha_str' BETWEEN fecha_inicio AND fecha_fin");
        
        if ($temp_result->num_rows > 0) {
            $temp = $temp_result->fetch_assoc();
            $precio_total += $precio_base * $temp['multiplicador'];
        } else {
            $precio_total += $precio_base;
        }
        
        $fecha_actual->modify('+1 day');
    }
    
    $sql = "INSERT INTO reservas (usuario_id, fecha_entrada, fecha_salida, estado, notas, total) 
            VALUES ($usuario_id, '$fecha_entrada', '$fecha_salida', 'confirmada', '$notas', $precio_total)";
    
    if ($conn->query($sql) === TRUE) {
        $reserva_id = $conn->insert_id;
        
        $precio_noche = $precio_total / $dias;
        $sql = "INSERT INTO detalles_reserva (reserva_id, habitacion_id, precio_noche, cantidad_noches, subtotal) 
                VALUES ($reserva_id, $habitacion_id, $precio_noche, $dias, $precio_total)";
        $conn->query($sql);
        
        if (isset($_POST['huespedes'])) {
            $huespedes = json_decode($_POST['huespedes'], true);
            foreach ($huespedes as $huesped) {
                $nombre = $conn->real_escape_string($huesped['nombre']);
                $email = $conn->real_escape_string($huesped['email']);
                $telefono = $conn->real_escape_string($huesped['telefono']);
                $documento = $conn->real_escape_string($huesped['documento'] ?? '');
                
                $sql = "INSERT INTO huespedes (reserva_id, nombre, email, telefono, documento) 
                        VALUES ($reserva_id, '$nombre', '$email', '$telefono', '$documento')";
                $conn->query($sql);
            }
        }
        
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $conn->error]);
    }
}
elseif ($action === 'listar') {
    $sql = "SELECT r.*, 
            GROUP_CONCAT(CONCAT(h.numero, ' (', h.tipo, ')') SEPARATOR ', ') as habitaciones,
            COUNT(DISTINCT hu.id) as cantidad_huespedes
            FROM reservas r 
            LEFT JOIN detalles_reserva dr ON r.id = dr.reserva_id
            LEFT JOIN habitaciones h ON dr.habitacion_id = h.id
            LEFT JOIN huespedes hu ON r.id = hu.reserva_id
            WHERE r.usuario_id = $usuario_id 
            GROUP BY r.id
            ORDER BY r.fecha_reserva DESC";
    
    $result = $conn->query($sql);
    $reservas = [];
    
    while ($row = $result->fetch_assoc()) {
        $reserva_id = $row['id'];
        $huespedes_result = $conn->query("SELECT * FROM huespedes WHERE reserva_id = $reserva_id");
        $huespedes = [];
        while ($huesped = $huespedes_result->fetch_assoc()) {
            $huespedes[] = $huesped;
        }
        
        $row['huespedes'] = $huespedes;
        $reservas[] = $row;
    }
    
    echo json_encode($reservas);
}
elseif ($action === 'cancelar') {
    $reserva_id = intval($_POST['reserva_id']);
    $result = $conn->query("SELECT usuario_id FROM reservas WHERE id = $reserva_id");
    $reserva = $result->fetch_assoc();
    
    if ($reserva['usuario_id'] == $usuario_id) {
        $sql = "UPDATE reservas SET estado = 'cancelada' WHERE id = $reserva_id";
        if ($conn->query($sql) === TRUE) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => $conn->error]);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'No autorizado']);
    }
}
?>
