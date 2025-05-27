<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>😵 ¡Error en el servidor!</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1f1c2c, #928dab);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            text-align: center;
        }
        .error-container {
            max-width: 500px;
            padding: 2rem;
            background: rgba(0, 0, 0, 0.4);
            border-radius: 16px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        }
        h1 {
            font-size: 6rem;
            margin: 0;
        }
        h2 {
            font-size: 2rem;
            margin: 1rem 0;
        }
        p {
            font-size: 1rem;
            color: #ccc;
        }
        a {
            margin-top: 1.5rem;
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background-color: #ff4e50;
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s ease;
        }
        a:hover {
            background-color: #ff2e30;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <h1>500</h1>
        <h2>¡Ups! Algo salió mal 😔</h2>
        <p>Estamos teniendo problemas internos. Intenta recargar la página o vuelve más tarde.</p>
        <a href="{{ url('/') }}">Volver al inicio</a>
    </div>
</body>
</html>
