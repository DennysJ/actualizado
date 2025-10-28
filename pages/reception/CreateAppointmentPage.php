<?php
require '../../components/Header.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agendar Cita Veterinaria</title>
    <link rel="stylesheet" href="../../css/reception.css">
</head>
<body>
    <div class="container">
        <?php renderHeader('Agendar Cita'); ?>
        <form action="../../actions/create_appointment.php" method="POST">
            <div class="form-group">
                <label for="fecha">Fecha:</label>
                <input type="date" name="fecha" id="fecha" required>
            </div>
            <div class="form-group">
                <label for="hora">Hora:</label>
                <input type="time" name="hora" id="hora" required>
            </div>
            <div class="form-group">
                <label for="motivo">Motivo:</label>
                <textarea name="motivo" id="motivo" rows="4" required></textarea>
            </div>
            <div class="form-group">
                <label for="mascota">Nombre de la mascota:</label>
                <input type="text" name="mascota" id="mascota" required>
            </div>
            <div class="form-group">
                <label for="veterinario">Veterinario asignado:</label>
                <input type="text" name="veterinario" id="veterinario" required>
            </div>
            <input type="submit" value="Guardar Cita" class="btn">
            <a href="../ReceptionDashboardPage.php" class="btn btn-secondary">Regresar</a>
        </form>
    </div>
</body>
</html>