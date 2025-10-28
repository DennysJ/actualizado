<?php
require '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];
    $motivo = $_POST['motivo'];
    $mascota = $_POST['mascota'];
    $veterinario = $_POST['veterinario'];

    $sql = "INSERT INTO citas (fecha, hora, motivo, mascota, veterinario) VALUES (:fecha, :hora, :motivo, :mascota, :veterinario)";
    $stmt = $pdo->prepare($sql);

    try {
        $stmt->execute([
            ':fecha' => $fecha,
            ':hora' => $hora,
            ':motivo' => $motivo,
            ':mascota' => $mascota,
            ':veterinario' => $veterinario
        ]);
        header('Location: ../pages/ReceptionDashboardPage.php?status=success');
    } catch (PDOException $e) {
        header('Location: ../pages/reception/CreateAppointmentPage.php?status=error');
    }
} else {
    header('Location: ../pages/reception/CreateAppointmentPage.php');
}
?>