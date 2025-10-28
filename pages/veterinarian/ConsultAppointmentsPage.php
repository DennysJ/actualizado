<?php
require '../../config/database.php';

$sql = "SELECT fecha, hora, motivo, mascota, veterinario FROM citas ORDER BY fecha, hora";
$result = $pdo->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consultar Citas</title>
    <link rel="stylesheet" href="../../css/veterinarian.css">
</head>
<body>
    <div class="container">
        <h2>Listado de Citas</h2>
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Motivo</th>
                    <th>Mascota</th>
                    <th>Veterinario</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->rowCount() > 0) {
                    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row["fecha"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["hora"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["motivo"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["mascota"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["veterinario"]) . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No hay citas registradas.</td></tr>";
                }
                ?>
            </tbody>
        </table>
        <a href="VeterinarianDashboardPage.php" class="btn btn-secondary">Volver al menú</a>
    </div>
</body>
</html>