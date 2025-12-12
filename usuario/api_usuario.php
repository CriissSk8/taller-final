<?php
require_once '../config.php';

if (!isset($_SESSION['usuario_id'])) {
    http_response_code(403);
    exit();
}

header('Content-Type: application/json');

$usuario_id = $_SESSION['usuario_id'];
$result = $conn->query("SELECT id, nombre, email, telefono FROM usuarios WHERE id = $usuario_id");
$usuario = $result->fetch_assoc();

echo json_encode($usuario);
?>
