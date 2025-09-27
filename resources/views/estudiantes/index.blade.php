<h2>Listado de Estudiantes</h2>

<form method="GET" action="{{ route('estudiantes.index') }}">
    <input type="text" name="carne" placeholder="Buscar por carné" value="{{ request('carne') }}">
    
    <select name="facultad_id">
        <option value="">-- Facultad --</option>
        @foreach($facultades as $facultad)
            <option value="{{ $facultad->id }}" {{ request('facultad_id') == $facultad->id ? 'selected' : '' }}>
                {{ $facultad->nombre }}
            </option>
        @endforeach
    </select>

    <button type="submit">Filtrar</button>
</form>

<table border="1" cellpadding="5">
    <thead>
        <tr>
            <th>Carné</th>
            <th>Nombre</th>
            <th>Apellidos</th>
            <th>Facultad</th>
            <th>Email</th>
        </tr>
    </thead>
    <tbody>
        @foreach($estudiantes as $e)
            <tr>
                <td>{{ $e->carne_1 }}-{{ $e->carne_2 }}-{{ $e->carne_3 }}</td>
                <td>{{ $e->nombre_completo }}</td>
                <td>{{ $e->apellidos }}</td>
                <td>{{ $e->facultad->nombre ?? 'Sin facultad' }}</td>
                <td>{{ $e->email }}</td>
            </tr>
        @endforeach
          @include('components.menu')
          <a href="{{ route('estudiantes.pdf') }}" target="_blank">
    <button style="margin-bottom: 20px;">📄 Exportar listado a PDF</button>
</a>
    </tbody>
</table>