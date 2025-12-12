<?php
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $email = $conn->real_escape_string($email);

    $sql = "SELECT id, password, tipo FROM usuarios WHERE email = '$email'";
    $result = $conn->query($sql);
    
    if (!$result) {
        die("Error en la consulta: " . $conn->error);
    }
    
    if ($result->num_rows === 1) {
        $usuario = $result->fetch_assoc();
        
        if (password_verify($password, $usuario['password'])) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['tipo'] = $usuario['tipo'];
            
            if ($usuario['tipo'] === 'admin') {
                header('Location: ../admin/dashboard.php');
            } else {
                header('Location: ../usuario/dashboard.php');
            }
            exit();
        } else {
            $_SESSION['error'] = 'Contraseña incorrecta';
        }
    } else {
        $_SESSION['error'] = 'Email no encontrado';
    }
    
    header('Location: ../index.php');
    exit();
}
?>
