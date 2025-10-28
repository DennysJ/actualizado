<?php
require '../components/Header.php';
require '../components/MenuGrid.php';

$menuItems = [
    ['link' => '../consultaci.php', 'icon' => '🩺', 'title' => 'Consultar Consultas'],
    ['link' => '../recetas.html', 'icon' => '💊', 'title' => 'Recetas Médicas'],
    ['link' => '../citas.html', 'icon' => '📅', 'title' => 'Programar Citas'],
    ['link' => '../consultaconsulta.php', 'icon' => '📅', 'title' => 'Consultar Citas'],
    ['link' => '../consultavete.php', 'icon' => '🐕', 'title' => 'Mascotas Registradas'],
];

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Panel Veterinario - Moritos Pet</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <div class="container">
        <?php renderHeader('Panel de Veterinario'); ?>
        
        <div class="welcome-text">
            <h3>¡Bienvenido, Doctor/a!</h3>
            <p>Gestiona eficientemente las consultas, recetas y citas de tus pacientes peludos desde este panel de control.</p>
        </div>

        <?php renderMenuGrid($menuItems); ?>

        <a href="../adminpantalla.html" class="logout-btn">🚪 Volver al menú</a>
    </div>
</body>
</html>