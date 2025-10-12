<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Restablecer Contraseña</title>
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

        .boton {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 24px;
            background-color: #1A91F0;
            color: #fff !important;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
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

        <h1>Hola 👋</h1>
        <p>Haz clic en el siguiente botón para restablecer tu contraseña:</p>
        <a href="{{ $url }}" class="boton">Restablecer Contraseña</a>
        <p style="margin-top: 30px;">Si no solicitaste esto, puedes ignorar este correo con seguridad.</p>

        <div class="footer">
            © {{ date('Y') }} Plan24. Todos los derechos reservados.
        </div>
    </div>
</body>
</html>
