<!DOCTYPE html>
<html lang="es">
    
<head>
    <meta charset="UTF-8">
    <title>Formulario de Solicitud</title>
    <style>
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, select { width: 300px; padding: 5px; margin-top: 5px; }
        .error { color: red; font-size: 14px; }
        .success { color: green; font-weight: bold; margin-bottom: 15px; }
    </style>
</head>
<body>

    <h2>Formulario de Solicitud</h2>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('estudiantes.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Carné:</label><br>
        <input type="text" name="carne_1" placeholder="1190" value="{{ old('carne_1') }}">
        <input type="text" name="carne_2" placeholder="22" value="{{ old('carne_2') }}">
        <input type="text" name="carne_3" placeholder="102" value="{{ old('carne_3') }}">
        @error('carne_1') <div class="error">{{ $message }}</div> @enderror
        @error('carne_2') <div class="error">{{ $message }}</div> @enderror
        @error('carne_3') <div class="error">{{ $message }}</div> @enderror

        <label>Nombre completo:</label><br>
        <input type="text" name="nombre_completo" value="{{ old('nombre_completo') }}">
        @error('nombre_completo') <div class="error">{{ $message }}</div> @enderror

        <label>Apellidos:</label><br>
        <input type="text" name="apellidos" value="{{ old('apellidos') }}">
        @error('apellidos') <div class="error">{{ $message }}</div> @enderror

        <label>DPI:</label><br>
        <input type="text" name="dpi" value="{{ old('dpi') }}">
        @error('dpi') <div class="error">{{ $message }}</div> @enderror

        <label>NIT:</label><br>
        <input type="text" name="nit" value="{{ old('nit') }}">

        <label>Email:</label><br>
        <input type="email" name="email" value="{{ old('email') }}">
        @error('email') <div class="error">{{ $message }}</div> @enderror

        <label>Otro Email:</label><br>
        <input type="email" name="otro_email" value="{{ old('otro_email') }}">

        <label>Teléfono móvil:</label><br>
        <input type="text" name="telefono_movil" value="{{ old('telefono_movil') }}">
        @error('telefono_movil') <div class="error">{{ $message }}</div> @enderror

        <label>Otro teléfono móvil:</label><br>
        <input type="text" name="otro_telefono_movil" value="{{ old('otro_telefono_movil') }}">

        <label>Facultad:</label><br>
        <select name="facultad_id">
            <option value="">-- Selecciona --</option>
            @foreach($facultades as $facultad)
                <option value="{{ $facultad->id }}" {{ old('facultad_id') == $facultad->id ? 'selected' : '' }}>
                    {{ $facultad->nombre }}
                </option>
            @endforeach
        </select>

        <label>Adjuntar DPI (máx 2MB):</label><br>
        <input type="file" name="archivo_dpi" accept=".pdf,.jpg,.jpeg,.png">
        @error('archivo_dpi') <div class="error">{{ $message }}</div> @enderror

        <br><br>
        <button type="submit">Enviar solicitud</button>
    </form>

</body>
</html>