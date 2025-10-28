<?php
require '../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_mascota = $_POST['id_mascota'];
    $diagnostico = $_POST['diagnostico'];
    $tratamiento = $_POST['tratamiento'];
    $id_veterinario = $_POST['id_veterinario'];
    $fecha = date('Y-m-d H:i:s');

    try {
        $sql = "INSERT INTO expedientes (id_mascota, id_veterinario, fecha, diagnostico, tratamiento) VALUES (:id_mascota, :id_veterinario, :fecha, :diagnostico, :tratamiento)";
        $stmt = $pdo->prepare($sql);
        
        $stmt->bindParam(':id_mascota', $id_mascota);
        $stmt->bindParam(':id_veterinario', $id_veterinario);
        $stmt->bindParam(':fecha', $fecha);
        $stmt->bindParam(':diagnostico', $diagnostico);
        $stmt->bindParam(':tratamiento', $tratamiento);
        
        $stmt->execute();
        
        header("Location: ../pages/veterinarian/ManageRecordsPage.php?status=success");
        exit;
    } catch (PDOException $e) {
        header("Location: ../pages/veterinarian/ManageRecordsPage.php?status=error&message=" . urlencode($e->getMessage()));
        exit;
    }
}
?>