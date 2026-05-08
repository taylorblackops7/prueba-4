<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Servidor Web Futurista</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #0f0f1a, #1a1a2e);
      color: #fff;
      text-align: center;
    }

    h1 {
      margin-top: 50px;
      font-size: 2.5em;
      color: cyan;
      animation: glow 2s infinite alternate;
    }

    @keyframes glow {
      from { text-shadow: 0 0 10px cyan; }
      to { text-shadow: 0 0 20px magenta; }
    }

    .botones {
      margin-top: 60px;
      display: flex;
      justify-content: center;
      gap: 20px;
    }

    button {
      padding: 15px 30px;
      border: none;
      border-radius: 8px;
      font-size: 1em;
      cursor: pointer;
      background: #222;
      color: #fff;
      transition: all 0.3s ease;
    }

    button:hover {
      transform: scale(1.1);
      box-shadow: 0 0 15px cyan;
    }

    #inicio:hover { background: lime; color: black; }
    #registro:hover { background: cyan; color: black; }
    #login:hover { background: magenta; color: black; }
  </style>
</head>
<body>
  <h1>Bienvenido, este es mi Servidor Web</h1>

  <div class="botones">
    <button id="inicio">🏠 Inicio</button>
    <button id="registro">📝 Registrarme</button>
    <button id="login">🔑 Iniciar Sesión</button>
  </div>

  <script>
    document.getElementById("inicio").addEventListener("click", () => {
      alert("Has vuelto a la página principal.");
    });

    document.getElementById("registro").addEventListener("click", () => {
      alert("Pantalla de Registro.");
    });

    document.getElementById("login").addEventListener("click", () => {
      alert("Pantalla de Inicio de Sesión.");
    });
  </script>
</body>
</html>
