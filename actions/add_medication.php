<?php
require '../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $cantidad = $_POST['cantidad'];
    $precio = $_POST['precio'];

    try {
        $sql = "INSERT INTO medicamentos (nombre, descripcion, cantidad, precio) VALUES (:nombre, :descripcion, :cantidad, :precio)";
        $stmt = $pdo->prepare($sql);

        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':descripcion', $descripcion);
        $stmt->bindParam(':cantidad', $cantidad);
        $stmt->bindParam(':precio', $precio);

        $stmt->execute();

        header("Location: ../pages/veterinarian/MedicationInventoryPage.php?status=success");
        exit;
    } catch (PDOException $e) {
        header("Location: ../pages/veterinarian/MedicationInventoryPage.php?status=error&message=" . urlencode($e->getMessage()));
        exit;
    }
}
?>