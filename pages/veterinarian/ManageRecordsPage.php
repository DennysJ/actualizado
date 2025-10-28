<?php
require '../../config/database.php';

// Lógica para obtener las mascotas
$sql_mascotas = "SELECT id, nombre, especie, raza, id_dueno FROM mascotas ORDER BY nombre";
$result_mascotas = $pdo->query($sql_mascotas);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestionar Expedientes</title>
    <link rel="stylesheet" href="../../css/veterinarian.css">
</head>
<body>
    <div class="container">
        <h2>Gestionar Expedientes</h2>

        <h3>Mascotas Registradas</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Especie</th>
                    <th>Raza</th>
                    <th>ID Dueño</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result_mascotas->rowCount() > 0) {
                    while ($row = $result_mascotas->fetch(PDO::FETCH_ASSOC)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row["id"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["nombre"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["especie"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["raza"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["id_dueno"]) . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No hay mascotas registradas.</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <hr>

        <h3>Crear Nuevo Expediente</h3>
        <form action="../../actions/create_record.php" method="post">
            <div class="form-group">
                <label>ID Mascota:</label>
                <input type="number" name="id_mascota" required>
            </div>
            <div class="form-group">
                <label>Diagnóstico:</label>
                <textarea name="diagnostico" required></textarea>
            </div>
            <div class="form-group">
                <label>Tratamiento:</label>
                <textarea name="tratamiento" required></textarea>
            </div>
            <div class="form-group">
                <label>ID Veterinario:</label>
                <input type="number" name="id_veterinario" required>
            </div>
            <input type="submit" value="Crear Expediente" class="btn">
        </form>

        <a href="VeterinarianDashboardPage.php" class="btn btn-secondary">Volver al menú</a>
    </div>
</body>
</html>