<?php
require_once '../config.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'admin') {
    http_response_code(403);
    exit();
}

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

if ($action === 'crear') {
    $numero = $conn->real_escape_string($_POST['numero']);
    $tipo = $conn->real_escape_string($_POST['tipo']);
    $capacidad = intval($_POST['capacidad']);
    $precio_base = floatval($_POST['precio_base']);
    $descripcion = $conn->real_escape_string($_POST['descripcion']);

    $result = $conn->query("SELECT id FROM habitaciones WHERE numero = '$numero'");
    if ($result->num_rows > 0) {
        echo json_encode(['success' => false, 'error' => 'Ya existe una habitación con ese número']);
        exit();
    }

    $sql = "INSERT INTO habitaciones (numero, tipo, capacidad, precio_base, descripcion) 
            VALUES ('$numero', '$tipo', $capacidad, $precio_base, '$descripcion')";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $conn->error]);
    }
}
elseif ($action === 'listar') {
    $result = $conn->query("SELECT * FROM habitaciones ORDER BY numero");
    $habitaciones = [];
    while ($row = $result->fetch_assoc()) {
        $habitaciones[] = $row;
    }
    echo json_encode($habitaciones);
}
elseif ($action === 'eliminar') {
    $id = intval($_POST['id']);
    $sql = "DELETE FROM habitaciones WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $conn->error]);
    }
}
elseif ($action === 'editar') {
    $id = intval($_POST['id']);
    $numero = $conn->real_escape_string($_POST['numero']);
    $tipo = $conn->real_escape_string($_POST['tipo']);
    $capacidad = intval($_POST['capacidad']);
    $precio_base = floatval($_POST['precio_base']);
    $descripcion = $conn->real_escape_string($_POST['descripcion']);

    $sql = "UPDATE habitaciones SET numero='$numero', tipo='$tipo', capacidad=$capacidad, 
            precio_base=$precio_base, descripcion='$descripcion' WHERE id=$id";
    
    if ($conn->query($sql) === TRUE) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $conn->error]);
    }
}
?>
