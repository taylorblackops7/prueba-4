<?php
$host = "localhost:8012";
$user = "root";
$pass = "";
$db   = "faze_"; // Asegúrate que este sea el nombre de tu BD

$conexion = mysqli_connect($host, $user, $pass, $db);

// Consulta para traer a todos los alumnos
$consulta = "SELECT * FROM alumnos";
$resultado = mysqli_query($conexion, $consulta);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Registrados</title>
    <style>
        body { background-color: #0f0f1a; color: white; font-family: sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: rgba(255,255,255,0.05); }
        th, td { padding: 15px; border: 1px solid rgba(0,212,255,0.3); text-align: left; }
        th { background-color: #00d4ff; color: black; }
        tr:hover { background: rgba(0,212,255,0.1); }
        .btn-volver { color: #00d4ff; text-decoration: none; border: 1px solid #00d4ff; padding: 10px; border-radius: 5px; }
    </style>
</head>
<body>
    <h1>Alumnos Registrados</h1>
    <a href="dashboard.php" class="btn-volver">Volver al Panel</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Especialidad</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($resultado)) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['nombre']; ?></td>
                    <td><?php echo $row['especialidad']; ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>