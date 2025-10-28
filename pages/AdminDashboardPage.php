<?php
require '../components/Header.php';
require '../components/MenuGrid.php';

$menuItems = [
    ['link' => './admin/UserManagementPage.php', 'icon' => '👥', 'title' => 'Gestión de Usuarios'],
    ['link' => './VeterinarioDashboardPage.php', 'icon' => '🏥', 'title' => 'Control de Veterinaria'],
    ['link' => './admin/PetManagementPage.php', 'icon' => '🐕', 'title' => 'Gestión de Mascotas'],
];

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Panel de Administrador - Moritos Pet</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <div class="container">
        <?php renderHeader('Panel de Administrador'); ?>

        <?php renderMenuGrid($menuItems); ?>

        <a href="./LoginPage.php" class="logout-btn">🚪 Cerrar Sesión</a>
    </div>
</body>
</html>