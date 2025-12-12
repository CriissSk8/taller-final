<?php
require_once '../config.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'admin') {
    http_response_code(403);
    exit();
}

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

if ($action === 'listar') {
    $sql = "SELECT r.*, u.nombre as usuario_nombre, u.email as usuario_email 
            FROM reservas r 
            JOIN usuarios u ON r.usuario_id = u.id 
            ORDER BY r.fecha_reserva DESC";
    
    $result = $conn->query($sql);
    $reservas = [];
    
    while ($row = $result->fetch_assoc()) {
        $reserva_id = $row['id'];
        
        $detalles_result = $conn->query("SELECT dr.*, h.numero FROM detalles_reserva dr 
                                         JOIN habitaciones h ON dr.habitacion_id = h.id 
                                         WHERE dr.reserva_id = $reserva_id");
        $detalles = [];
        while ($detalle = $detalles_result->fetch_assoc()) {
            $detalles[] = $detalle;
        }
        
        $huespedes_result = $conn->query("SELECT * FROM huespedes WHERE reserva_id = $reserva_id");
        $huespedes = [];
        while ($huesped = $huespedes_result->fetch_assoc()) {
            $huespedes[] = $huesped;
        }
        
        $row['detalles'] = $detalles;
        $row['huespedes'] = $huespedes;
        $reservas[] = $row;
    }
    
    echo json_encode($reservas);
}
?>
