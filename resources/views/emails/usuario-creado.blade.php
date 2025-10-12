<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cuenta Creada</title>
    <style>
        body {
            background-color: #ffffff;
            color: #1A91F0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 40px;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            border: 1px solid #1A91F0;
            border-radius: 12px;
            padding: 30px;
            background-color: #fff;
        }

        h1 {
            color: #1A91F0;
        }

        p {
            font-size: 16px;
            line-height: 1.5;
        }

        .datos {
            background: #f4f8fb;
            border-radius: 8px;
            padding: 16px;
            margin: 20px 0;
            color: #333;
        }

        .footer {
            margin-top: 40px;
            font-size: 12px;
            color: #999;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <div style="text-align: center; margin-bottom: 30px;">
            <img src="https://plan24.cl/wp-content/uploads/2021/01/marcaplan24-01.png" alt="Logo Plan24" style="max-width: 180px;">
        </div>

        <h1>¡Bienvenido a Plan24!</h1>
        <p>Tu cuenta ha sido creada exitosamente. Aquí tienes tus datos de acceso:</p>
        <div class="datos">
            <strong>Correo electrónico:</strong> {{ $email }}<br>
            <strong>Contraseña:</strong> {{ $password }}
        </div>
        <p>Te recomendamos cambiar tu contraseña después de iniciar sesión por primera vez.</p>

        <div class="footer">
            © {{ date('Y') }} Plan24. Todos los derechos reservados.
        </div>
    </div>
</body>
</html>
