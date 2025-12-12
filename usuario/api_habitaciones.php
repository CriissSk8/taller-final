<?php
require_once '../config.php';

if (!isset($_SESSION['usuario_id'])) {
    http_response_code(403);
    exit();
}

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

if ($action === 'buscar') {
    $fecha_entrada = $conn->real_escape_string($_GET['fecha_entrada']);
    $fecha_salida = $conn->real_escape_string($_GET['fecha_salida']);
    $tipo = $conn->real_escape_string($_GET['tipo'] ?? '');
    
    $sql = "SELECT * FROM habitaciones WHERE estado = 'disponible'";
    
    if ($tipo) {
        $sql .= " AND tipo = '$tipo'";
    }
    
    $result = $conn->query($sql);
    $habitaciones = [];
    
    while ($row = $result->fetch_assoc()) {
        $hab_id = $row['id'];
        $ocupada = $conn->query("SELECT COUNT(*) as count FROM detalles_reserva dr 
                                 JOIN reservas r ON dr.reserva_id = r.id 
                                 WHERE dr.habitacion_id = $hab_id 
                                 AND r.estado IN ('confirmada', 'pendiente')
                                 AND NOT (r.fecha_salida <= '$fecha_entrada' OR r.fecha_entrada >= '$fecha_salida')")->fetch_assoc();
        
        if ($ocupada['count'] == 0) {
            $habitaciones[] = $row;
        }
    }
    
    echo json_encode($habitaciones);
}
elseif ($action === 'calcular_precio') {
    $habitacion_id = intval($_GET['habitacion_id']);
    $fecha_entrada = $conn->real_escape_string($_GET['fecha_entrada']);
    $fecha_salida = $conn->real_escape_string($_GET['fecha_salida']);
    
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
    
    $precio_noche = $dias > 0 ? $precio_total / $dias : $precio_base;
    
    echo json_encode([
        'precio_noche' => round($precio_noche, 2),
        'total' => round($precio_total, 2),
        'dias' => $dias
    ]);
}
?>
