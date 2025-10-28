<?php
require '../../components/Header.php';
// Aquí podrías incluir lógica para verificar la sesión del veterinario.
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Veterinario</title>
    <link rel="stylesheet" href="../../css/veterinarian.css">
</head>
<body>
    <div class="container">
        <?php renderHeader('Panel de Veterinario', ['user' => 'Dr. Nombre Apellido']); ?>
        
        <div class="welcome-text">
            <h3>¡Bienvenido, Doctor/a!</h3>
            <p>Gestiona eficientemente las consultas, recetas y citas de tus pacientes peludos desde este panel de control.</p>
        </div>

        <div class="menu-grid">
            <a href="ConsultAppointmentsPage.php" class="menu-item">
                <div class="menu-icon">📅</div>
                <span>Consultar Citas</span>
            </a>
            <a href="ManageRecordsPage.php" class="menu-item">
                <div class="menu-icon">🩺</div>
                <span>Gestionar Expedientes</span>
            </a>
            <a href="MedicationInventoryPage.php" class="menu-item">
                <div class="menu-icon">💊</div>
                <span>Inventario de Medicamentos</span>
            </a>
        </div>

        <a href="../../index.php" class="logout-btn">
            <span>🚪</span>
            Cerrar Sesión
        </a>
    </div>
</body>
</html>