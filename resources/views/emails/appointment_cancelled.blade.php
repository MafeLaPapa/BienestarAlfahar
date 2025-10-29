<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cita Cancelada</title>
    <style>
        /* General styling for email */
        body {
            font-family: Arial, sans-serif;
            color: #333333;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 30px auto;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .header {
            background-color: rgb(30, 24, 111);
            padding: 10px 0;
            text-align: center;
            color: #ffffff;
            font-size: 24px;
            font-weight: bold;
            border-top-left-radius: 8px;
            border-top-right-radius: 8px;
        }
        .content {
            margin: 20px 0;
            line-height: 1.6;
            color: #666666;
        }
        .content p {
            margin: 10px 0;
        }
        .footer {
            text-align: center;
            padding: 10px;
            font-size: 12px;
            color: #aaaaaa;
            border-top: 1px solid #dddddd;
        }
        .button {
            display: inline-block;
            padding: 10px 20px;
            margin-top: 20px;
            background-color: rgb(30, 24, 111);
            color: #ffffff;
            text-decoration: none;
            font-weight: bold;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            Notificación de Cancelación de Cita
        </div>
        <div class="content">
            <p>Hola {{ $date->name }} {{ $date->last_name }},</p>
            <p>Lamentamos informarte que tu cita programada ha sido cancelada.</p>
            <p><strong>Detalles de la cita:</strong></p>
            <ul>
                <li><strong>Fecha:</strong> {{ $date->day }}</li>
                <li><strong>Hora:</strong> {{ $date->hour }}</li>
            </ul>
            <p>Si deseas reprogramar tu cita o tienes alguna pregunta, no dudes en contactarnos.</p>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} Alfahar. Todos los derechos reservados.
        </div>
    </div>
</body>
</html>
