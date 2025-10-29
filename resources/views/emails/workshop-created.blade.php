<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmación de yoga</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap');

        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f7f7f7;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 30px auto;
            background-color: #ffffff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border: 1px solid #eaeaea;
        }

        h1 {
            background-color: rgba(20, 34, 111);
            color: white;
            padding: 20px;
            border-radius: 12px 12px 0 0;
            text-align: center;
            font-size: 28px;
            font-weight: bold;
            margin: 0 -25px 20px -25px;
        }

        p {
            font-size: 16px;
            color: #555;
            line-height: 1.7;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px 15px;
            border-bottom: 1px solid #dddddd;
            text-align: left;
        }

        th {
            background-color: rgba(20, 34, 111);
            color: white;
            font-weight: 700;
            font-size: 16px;
        }

        td {
            font-size: 15px;
            color: #666;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 14px;
            color: #888;
        }

        .footer p {
            margin: 5px 0;
        }

        
        .cta-button {
            display: inline-block;
            background-color: rgba(20, 34, 111);
            color: white;
            padding: 12px 20px;
            text-align: center;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            border-radius: 8px;
            margin-top: 20px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .cta-button:hover {
            background-color: rgba(20, 34, 111);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Confirmación de yoga</h1>

        <p>Estimado(a) <strong>{{ $workshop->name }} {{ $workshop->last_name }}</strong>,</p>
        <p>Te confirmamos que el registro de yoga ha sido exitoso. Aquí tienes los detalles de tu inscripción:</p>

        <table>
            <tr>
                <th>Detalle</th>
                <th>Información</th>
            </tr>
            <tr>
                <td><strong>Nombre Completo</strong></td>
                <td>{{ $workshop->name }} {{ $workshop->last_name }}</td>
            </tr>
            <tr>
                <td><strong>Documento</strong></td>
                <td>{{ $workshop->document }}</td>
            </tr>
            <tr>
                <td><strong>Correo Electrónico</strong></td>
                <td>{{ $workshop->email }}</td>
            </tr>
            <tr>
                <td><strong>Teléfono</strong></td>
                <td>{{ $workshop->phone }}</td>
            </tr>
            <tr>
                <td><strong>Fecha de adquisición:</strong></td>
                <td>{{ \Carbon\Carbon::parse($workshop->date)->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <td><strong>Paquete Seleccionado</strong></td>
                <td>{{ $program->package }}</td>
            </tr>
            <tr>
                <td><strong>Precio del Paquete</strong></td>
                <td>${{ number_format($program->cost, 2) }}</td>
            </tr>
            <tr>
                <td><strong>Sesiones del Paquete</strong></td>
                <td>{{ $program->sessions }} sesiones</td>
            </tr>
            <tr>
                <td><strong>Duración del Paquete</strong></td>
                <td>{{ $program->duration }}</td>
            </tr>
        </table>

        <div class="footer">
            <p>&copy; {{ date('Y') }} Alfahar. Todos los derechos reservados.</p>
        </div>
    </div>
</body>
</html>
