<?php
require '../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $password = $_POST['password'];
    $rol = $_POST['rol'];

    // Hashear la contraseña
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        $sql = "INSERT INTO usuarios (nombre, password, rol) VALUES (:nombre, :password, :rol)";
        $stmt = $pdo->prepare($sql);

        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':password', $hashed_password);
        $stmt->bindParam(':rol', $rol);

        $stmt->execute();

        header("Location: ../pages/admin/ManageUsersPage.php?status=success");
        exit;
    } catch (PDOException $e) {
        header("Location: ../pages/admin/ManageUsersPage.php?status=error&message=" . urlencode($e->getMessage()));
        exit;
    }
}
?>