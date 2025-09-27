<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Listado de Estudiantes</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
    </style>
</head>
<body>
    <h2>Listado de Estudiantes</h2>
    <table>
        <thead>
            <tr>
                <th>Carné</th>
                <th>Nombre</th>
                <th>Facultad</th>
            </tr>
        </thead>
        <tbody>
            @foreach($estudiantes as $e)
                <tr>
                    <td>{{ $e->carne_1 }}-{{ $e->carne_2 }}-{{ $e->carne_3 }}</td>
                    <td>{{ $e->nombre_completo }} {{ $e->apellidos }}</td>
                    <td>{{ $e->facultad->nombre ?? 'Sin facultad' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>