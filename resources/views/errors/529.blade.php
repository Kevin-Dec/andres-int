<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>🚫 Demasiadas solicitudes</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #373b44, #4286f4);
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
            font-size: 5rem;
            margin: 0;
        }

        h2 {
            font-size: 1.8rem;
            margin: 1rem 0;
        }

        p {
            font-size: 1rem;
            color: #dcdcdc;
        }

        a {
            margin-top: 1.5rem;
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background-color: #ff9800;
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s ease;
        }

        a:hover {
            background-color: #f57c00;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <h1>429</h1>
        <h2>¡Demasiadas solicitudes!</h2>
        <p>Has realizado demasiadas peticiones en poco tiempo.<br>Por favor, espera un momento y vuelve a intentarlo.</p>
        <a href="{{ url()->previous() }}">Volver</a>
    </div>
</body>
</html>
