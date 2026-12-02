
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar pregunta | SaberWeb</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #E8F3FC;
            margin: 0;
            padding: 40px 20px;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        h1 {
            color: #0B2D4D;
        }

        label {
            display: block;
            margin-top: 18px;
            font-weight: bold;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button {
            margin-top: 24px;
            padding: 12px 20px;
            background: #145DA0;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .error {
            color: #c62828;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Registrar pregunta</h1>
    <p>Agrega una nueva pregunta al banco de SaberWeb.</p>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('preguntas.store') }}" method="POST">
        @csrf

        <label for="enunciado">Enunciado</label>
        <textarea id="enunciado" name="enunciado" rows="5" required>{{ old('enunciado') }}</textarea>

        <label for="area">Área de conocimiento</label>
        <select id="area" name="area" required>
            <option value="">Selecciona un área</option>
            <option value="Matemáticas">Matemáticas</option>
            <option value="Lectura Crítica">Lectura Crítica</option>
            <option value="Ciencias Naturales">Ciencias Naturales</option>
            <option value="Sociales y Ciudadanas">Sociales y Ciudadanas</option>
            <option value="Inglés">Inglés</option>
        </select>

        <label for="dificultad">Dificultad</label>
        <select id="dificultad" name="dificultad" required>
            <option value="">Selecciona una dificultad</option>
            <option value="Básica">Básica</option>
            <option value="Media">Media</option>
            <option value="Alta">Alta</option>
        </select>

        <button type="submit">Guardar pregunta</button>
    </form>

    <p><a href="{{ route('preguntas.index') }}">Volver al listado</a></p>

</div>

</body>
</html>
