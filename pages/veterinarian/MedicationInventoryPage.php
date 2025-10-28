<?php
require '../../config/database.php';

$sql = "SELECT id, nombre, descripcion, cantidad, precio FROM medicamentos ORDER BY nombre";
$result = $pdo->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inventario de Medicamentos</title>
    <link rel="stylesheet" href="../../css/veterinarian.css">
</head>
<body>
    <div class="container">
        <h2>Inventario de Medicamentos</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Cantidad</th>
                    <th>Precio</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->rowCount() > 0) {
                    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row["id"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["nombre"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["descripcion"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["cantidad"]) . "</td>";
                        echo "<td>$" . htmlspecialchars($row["precio"]) . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No hay medicamentos en el inventario.</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <hr>

        <h3>Añadir Nuevo Medicamento</h3>
        <form action="../../actions/add_medication.php" method="post">
            <div class="form-group">
                <label>Nombre:</label>
                <input type="text" name="nombre" required>
            </div>
            <div class="form-group">
                <label>Descripción:</label>
                <textarea name="descripcion"></textarea>
            </div>
            <div class="form-group">
                <label>Cantidad:</label>
                <input type="number" name="cantidad" required>
            </div>
            <div class="form-group">
                <label>Precio:</label>
                <input type="number" step="0.01" name="precio" required>
            </div>
            <input type="submit" value="Añadir Medicamento" class="btn">
        </form>

        <a href="VeterinarianDashboardPage.php" class="btn btn-secondary">Volver al menú</a>
    </div>
</body>
</html>