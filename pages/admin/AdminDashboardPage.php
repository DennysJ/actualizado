<?php
require '../../components/Header.php';
// Aquí podrías incluir lógica para verificar la sesión del administrador.
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administrador</title>
    <link rel="stylesheet" href="../../css/admin.css">
</head>
<body>
    <div class="container">
        <?php renderHeader('Panel de Administrador', ['user' => 'Admin']); ?>
        
        <div class="welcome-text">
            <h3>¡Bienvenido, Administrador!</h3>
            <p>Desde este panel, puedes gestionar usuarios y ver reportes del sistema.</p>
        </div>

        <div class="menu-grid">
            <a href="ManageUsersPage.php" class="menu-item">
                <div class="menu-icon">👥</div>
                <span>Gestionar Usuarios</span>
            </a>
            <a href="ViewReportsPage.php" class="menu-item">
                <div class="menu-icon">📊</div>
                <span>Ver Reportes</span>
            </a>
        </div>

        <a href="../../index.php" class="logout-btn">
            <span>🚪</span>
            Cerrar Sesión
        </a>
    </div>
</body>
</html>