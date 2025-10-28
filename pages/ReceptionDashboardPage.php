<?php
require '../components/Header.php';
require '../components/MenuGrid.php';

$menuItems = [
    ['link' => './reception/CreateAppointmentPage.php', 'icon' => '📅', 'title' => 'Agendar Cita'],
    ['link' => './reception/ConsultCitasPage.php', 'icon' => '📑', 'title' => 'Consultar Citas'],
    ['link' => './reception/BillingPage.php', 'icon' => '💳', 'title' => 'Facturación'],
];

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Panel de Recepción - Moritos Pet</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <div class="container">
        <?php renderHeader('Panel de Recepción'); ?>

        <?php renderMenuGrid($menuItems); ?>

        <a href="./LoginPage.php" class="logout-btn">🚪 Cerrar Sesión</a>
    </div>
</body>
</html>