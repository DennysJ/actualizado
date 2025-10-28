<?php
require '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_consulta = $_POST['id_consulta'];
    $id_dueno = $_POST['id_dueno'];
    $id_mascota = $_POST['id_mascota'];
    $total = $_POST['total'];
    $metodo_pago = $_POST['metodo_pago'];
    $fecha = date("Y-m-d H:i:s");

    $sql = "INSERT INTO facturas (id_consulta, id_dueno, id_mascota, fecha, total, metodo_pago) VALUES (:id_consulta, :id_dueno, :id_mascota, :fecha, :total, :metodo_pago)";
    $stmt = $pdo->prepare($sql);

    try {
        $stmt->execute([
            ':id_consulta' => $id_consulta,
            ':id_dueno' => $id_dueno,
            ':id_mascota' => $id_mascota,
            ':fecha' => $fecha,
            ':total' => $total,
            ':metodo_pago' => $metodo_pago
        ]);
        $id_factura = $pdo->lastInsertId();
        // La generación del PDF se omite por ahora.
        header('Location: ../pages/reception/BillingPage.php?status=success&invoice_id=' . $id_factura);
    } catch (PDOException $e) {
        header('Location: ../pages/reception/BillingPage.php?status=error');
    }
} else {
    header('Location: ../pages/reception/BillingPage.php');
}
?>