<?php
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $telefono = $conn->real_escape_string($_POST['telefono'] ?? '');

    $result = $conn->query("SELECT id FROM usuarios WHERE email = '$email'");
    if ($result->num_rows > 0) {
        $_SESSION['error'] = 'El email ya está registrado';
        header('Location: ../index.php');
        exit();
    }

    $sql = "INSERT INTO usuarios (nombre, email, password, telefono, tipo) 
            VALUES ('$nombre', '$email', '$password', '$telefono', 'usuario')";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['usuario_id'] = $conn->insert_id;
        $_SESSION['tipo'] = 'usuario';
        header('Location: ../usuario/dashboard.php');
    } else {
        $_SESSION['error'] = 'Error al registrar usuario: ' . $conn->error;
        header('Location: ../index.php');
    }
    exit();
}
?>
