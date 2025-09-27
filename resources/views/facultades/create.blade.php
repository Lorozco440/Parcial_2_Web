<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Facultad</title>
    <style>
        label { display: block; margin-top: 10px; font-weight: bold; }
        input { width: 300px; padding: 5px; margin-top: 5px; }
        .success { color: green; font-weight: bold; margin-bottom: 15px; }
        .error { color: red; font-size: 14px; }
    </style>
</head>
<body>

    <h2>Registrar nueva facultad</h2>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('facultades.store') }}" method="POST">
        @csrf

        <label>Nombre de la facultad:</label>
        <input type="text" name="nombre" value="{{ old('nombre') }}">
        @error('nombre') <div class="error">{{ $message }}</div> @enderror

        <br><br>
        <button type="submit">Guardar</button>
    </form>

</body>
</html>