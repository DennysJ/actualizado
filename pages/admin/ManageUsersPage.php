<?php
require '../../config/database.php';

// Lógica para obtener los usuarios
$sql_users = "SELECT id, nombre, rol FROM usuarios ORDER BY nombre";
$result_users = $pdo->query($sql_users);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestionar Usuarios</title>
    <link rel="stylesheet" href="../../css/admin.css">
</head>
<body>
    <div class="container">
        <h2>Gestionar Usuarios</h2>

        <h3>Usuarios Existentes</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Rol</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result_users->rowCount() > 0) {
                    while ($row = $result_users->fetch(PDO::FETCH_ASSOC)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row["id"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["nombre"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["rol"]) . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='3'>No hay usuarios registrados.</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <hr>

        <h3>Añadir Nuevo Usuario</h3>
        <form action="../../actions/add_user.php" method="post">
            <div class="form-group">
                <label>Nombre:</label>
                <input type="text" name="nombre" required>
            </div>
            <div class="form-group">
                <label>Password:</label>
                <input type="password" name="password" required>
            </div>
            <div class="form-group">
                <label>Rol:</label>
                <select name="rol">
                    <option value="recepcionista">Recepcionista</option>
                    <option value="veterinario">Veterinario</option>
                </select>
            </div>
            <input type="submit" value="Añadir Usuario" class="btn">
        </form>

        <a href="AdminDashboardPage.php" class="btn btn-secondary">Volver al menú</a>
    </div>
</body>
</html>