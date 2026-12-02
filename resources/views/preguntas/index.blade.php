
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Banco de preguntas | SaberWeb</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #E8F3FC;
            padding: 40px 20px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        h1 {
            color: #0B2D4D;
        }

        .button {
            display: inline-block;
            background: #145DA0;
            color: white;
            padding: 10px 16px;
            text-decoration: none;
            border-radius: 6px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #0B2D4D;
            color: white;
        }

        .success {
            color: green;
            margin-top: 15px;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Banco de preguntas</h1>
    <p>Administra las preguntas de SaberWeb.</p>

    <a href="{{ route('preguntas.create') }}" class="button">
        Registrar pregunta
    </a>

    @if (session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <table>
        <thead>
            <tr>
                <th>Enunciado</th>
                <th>Área</th>
                <th>Dificultad</th>
                <th>Estado</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($preguntas as $pregunta)
                <tr>
                    <td>{{ $pregunta->enunciado }}</td>
                    <td>{{ $pregunta->area }}</td>
                    <td>{{ $pregunta->dificultad }}</td>
                    <td>{{ $pregunta->estado ? 'Activa' : 'Inactiva' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Todavía no hay preguntas registradas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

</body>
</html>
