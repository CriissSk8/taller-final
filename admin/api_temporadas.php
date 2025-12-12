<?php
require_once '../config.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'admin') {
    http_response_code(403);
    exit();
}

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

if ($action === 'crear') {
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $fecha_inicio = $conn->real_escape_string($_POST['fecha_inicio']);
    $fecha_fin = $conn->real_escape_string($_POST['fecha_fin']);
    $multiplicador = floatval($_POST['multiplicador']);

    $sql = "INSERT INTO temporadas (nombre, fecha_inicio, fecha_fin, multiplicador) 
            VALUES ('$nombre', '$fecha_inicio', '$fecha_fin', $multiplicador)";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $conn->error]);
    }
}
elseif ($action === 'listar') {
    $result = $conn->query("SELECT * FROM temporadas ORDER BY fecha_inicio");
    $temporadas = [];
    while ($row = $result->fetch_assoc()) {
        $temporadas[] = $row;
    }
    echo json_encode($temporadas);
}
elseif ($action === 'eliminar') {
    $id = intval($_POST['id']);
    $sql = "DELETE FROM temporadas WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $conn->error]);
    }
}
?>
