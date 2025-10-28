<?php
require '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = $_POST['txtusuario'];
    $contrasena = $_POST['txtcontrasena'];
    
    $stmt = $pdo->prepare("SELECT rol, nombre FROM usuarios WHERE usuario = :usuario AND contrasena = :contrasena");
    $stmt->bindParam(':usuario', $usuario);
    $stmt->bindParam(':contrasena', $contrasena);
    $stmt->execute();
    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

    header('Content-Type: application/json');

    if ($resultado) {
        echo json_encode(['success' => true, 'data' => $resultado]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Usuario o contraseña incorrectos']);
    }
}
?>