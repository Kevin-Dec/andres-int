<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>🔧 Servicio no disponible</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #2c3e50, #bdc3c7);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            text-align: center;
        }

        .error-container {
            max-width: 520px;
            padding: 2rem;
            background: rgba(0, 0, 0, 0.4);
            border-radius: 16px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        }

        h1 {
            font-size: 5rem;
            margin: 0;
        }

        h2 {
            font-size: 2rem;
            margin: 1rem 0;
        }

        p {
            font-size: 1rem;
            color: #e0e0e0;
        }

        a {
            margin-top: 1.5rem;
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background-color: #3498db;
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s ease;
        }

        a:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <h1>503</h1>
        <h2>Servicio no disponible</h2>
        <p>Estamos realizando tareas de mantenimiento o el servidor está temporalmente sobrecargado.<br>Por favor, vuelve en unos minutos.</p>
        <a href="{{ url('/') }}">Ir al inicio</a>
    </div>
</body>
</html>
