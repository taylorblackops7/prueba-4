<?php include("conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - CBTis 272</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #0f0f1a; /* Fondo negro */
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            overflow: hidden;
        }

        /* EL ARREGLO: Esto envía el brillo al fondo para que te deje escribir */
        .glow {
            position: absolute;
            width: 400px;
            height: 400px;
            background: #00d4ff;
            filter: blur(150px);
            opacity: 0.15;
            z-index: 0; /* Al fondo */
        }

        .container {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 40px;
            border-radius: 20px;
            width: 350px;
            position: relative;
            z-index: 10; /* Adelante para poder escribir */
            box-shadow: 0 8px 32px rgba(0,0,0,0.5);
            animation: fadeIn 0.8s ease-out;
        }

        h2 { color: #00d4ff; text-align: center; text-transform: uppercase; letter-spacing: 2px; }

        input {
            width: 100%;
            padding: 12px;
            margin: 15px 0;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(0, 212, 255, 0.3);
            border-radius: 8px;
            color: white;
            outline: none;
            box-sizing: border-box;
        }

        input:focus { border-color: #00d4ff; box-shadow: 0 0 10px rgba(0, 212, 255, 0.5); }

        .btn-save {
            width: 100%;
            padding: 15px;
            background: #00d4ff;
            color: black;
            border: none;
            border-radius: 50px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            text-transform: uppercase;
        }

        .btn-save:hover { box-shadow: 0 0 20px #00d4ff; transform: scale(1.02); }

        .back-link { display: block; text-align: center; margin-top: 20px; color: #888; text-decoration: none; font-size: 13px; }
        .back-link:hover { color: #00d4ff; }

        @keyframes fadeIn { from { opacity: 0; transform: scale(0.9); } to { opacity: 1; transform: scale(1); } }
    </style>
</head>
<body>
    <div class="glow"></div>

    <div class="container">
        <h2>Nuevo Alumno</h2>
        <form action="lista.php" method="POST">
            <input type="text" name="nombre" placeholder="Nombre completo" required>
            <input type="text" name="especialidad" placeholder="Especialidad (ej. Programación)" required>
            <button type="submit" class="btn-save">Guardar Registro</button>
        </form>
        <a href="dashboard.php" class="back-link">← Volver al Panel</a>
    </div>
</body>
</html>