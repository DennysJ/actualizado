<?php
require '../../config/database.php';

$sql = "SELECT mascotas.foto, mascotas.nombre, mascotas.raza, mascotas.especie, mascotas.edad, mascotas.genero, mascotas.peso, mascotas.estado, duenos.nombre AS nombre_dueno 
       FROM mascotas INNER JOIN duenos ON mascotas.id_dueno = duenos.id_dueno;";
$result = $pdo->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de Mascotas - MoritosPet</title>
    <link rel="stylesheet" href="../../css/pet-management.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Gestión de Mascotas</h1>
            <div class="header-actions">
                <a href="../../agdue.php" class="btn btn-primary">Agregar Dueños</a>
                <a href="../../duenos.php" class="btn btn-primary">Listado de Dueños</a>
                <a href="../../borrar.php" class="btn btn-primary">Eliminar/Editar Mascota</a>
                <a href="../../alta.php" class="btn btn-primary">Agregar Mascota</a>
                <a href="../AdminDashboardPage.php" class="btn btn-secondary">Volver al menú</a>
            </div>
        </div>

        <div class="content">
            <div class="search-section">
                <input type="text" class="search-input" placeholder="Buscar mascota por nombre, raza o dueño..." id="searchInput">
            </div>

            <div class="table-container">
                <table id="petsTable">
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Nombre</th>
                            <th>Especie</th>
                            <th>Raza</th>
                            <th>Edad</th>
                            <th>Género</th>
                            <th>Peso</th>
                            <th>Dueño</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result->rowCount() > 0) {
                            while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                                echo "<tr>";
                                $foto = !empty($row["foto"]) ? htmlspecialchars($row["foto"]) : "https://via.placeholder.com/60x60/cccccc/666666?text=Sin+Foto";
                                echo "<td><img src='$foto' alt='Foto de " . htmlspecialchars($row["nombre"]) . "' class='pet-photo'></td>";
                                echo "<td>" . htmlspecialchars($row["nombre"]) . "</td>";
                                echo "<td>" . htmlspecialchars($row["especie"]) . "</td>";
                                echo "<td>" . htmlspecialchars($row["raza"]) . "</td>";
                                echo "<td>" . htmlspecialchars($row["edad"]) . "</td>";
                                echo "<td>" . htmlspecialchars($row["genero"]) . "</td>";
                                echo "<td>" . htmlspecialchars($row["peso"]) . " kg</td>";
                                echo "<td>" . htmlspecialchars($row["nombre_dueno"]) . "</td>";
                                echo "<td>" . htmlspecialchars($row["estado"]) . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='9'>No hay mascotas registradas.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('searchInput').addEventListener('keyup', function() {
            let searchTerm = this.value.toLowerCase();
            let table = document.getElementById('petsTable');
            let rows = table.querySelectorAll('tbody tr');

            rows.forEach(row => {
                let cells = row.querySelectorAll('td');
                let match = false;
                cells.forEach(cell => {
                    if (cell.textContent.toLowerCase().includes(searchTerm)) {
                        match = true;
                    }
                });
                if (match) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>