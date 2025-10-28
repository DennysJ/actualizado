<?php
require '../../components/Header.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Generar Factura</title>
    <link rel="stylesheet" href="../../css/reception.css">
</head>
<body>
    <div class="container">
        <?php renderHeader('Generar Factura'); ?>
        <form action="../../actions/generate_invoice.php" method="post">
            <div class="form-group">
                <label>ID Consulta:</label>
                <input type="number" name="id_consulta" required>
            </div>
            <div class="form-group">
                <label>ID Dueño:</label>
                <input type="number" name="id_dueno" required>
            </div>
            <div class="form-group">
                <label>ID Mascota:</label>
                <input type="number" name="id_mascota" required>
            </div>
            <div class="form-group">
                <label>Total:</label>
                <input type="number" step="0.01" name="total" required>
            </div>
            <div class="form-group">
                <label>Método de pago:</label>
                <input type="text" name="metodo_pago" required>
            </div>
            <input type="submit" value="Generar Factura" class="btn">
            <a href="../ReceptionDashboardPage.php" class="btn btn-secondary">Volver al menú</a>
        </form>
    </div>
</body>
</html>