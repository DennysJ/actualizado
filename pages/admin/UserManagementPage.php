<?php
require '../../config/database.php';

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['eliminar_id'])) {
    $id_eliminar = intval($_POST['eliminar_id']);
    $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id_usuario = ?");
    $stmt->execute([$id_eliminar]);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

$sql = "SELECT id_usuario, rol, nombre, usuario,
        CASE rol
            WHEN '1' THEN 'Administrador'
            WHEN '2' THEN 'Recepcionista'
            WHEN '3' THEN 'Veterinario'
        END AS rol_nombre
        FROM usuarios";
$stmt = $pdo->query($sql);
if (!$stmt) {
    die("Error en la consulta");
}
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios - Veterinaria VetCare</title>
    <link rel="stylesheet" href="../../css/admin.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Gestión de Usuarios</h1>
            <p class="subtitle">Sistema de Administración - Veterinaria VetCare</p>
        </div>

        <div class="content">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Usuario</th>
                            <th>Usuario Sistema</th>
                            <th>Rol</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($usuarios as $fila): ?>
                            <tr>
                                <td><?php echo $fila['id_usuario']; ?></td>
                                <td><?php echo htmlspecialchars($fila['nombre']); ?></td>
                                <td><?php echo htmlspecialchars($fila['usuario']); ?></td>
                                <td><?php echo $fila['rol_nombre']; ?></td>
                                <td>
                                    <a class="btn btn-edit" href="../../editarusuario.php?id=<?php echo $fila['id_usuario']; ?>">Editar</a>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('¿Estás seguro de que deseas eliminar a este usuario?');">
                                        <input type="hidden" name="eliminar_id" value="<?php echo $fila['id_usuario']; ?>">
                                        <button type="submit" class="btn btn-delete">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <a href="../AdminDashboardPage.php" class="btn-back">Volver al Menú Principal</a>
            <a href="../../agregar.php" class="btn-back">Agregar</a>
        </div>
    </div>
</body>
</html>