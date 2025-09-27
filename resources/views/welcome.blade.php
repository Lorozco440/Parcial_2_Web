<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

       <nav style="margin-bottom: 30px; padding: 10px; background-color: #f0f0f0; border-radius: 8px;">
    <h3 style="margin-bottom: 15px;"> Menú principal</h3>
    <ul style="list-style: none; padding: 0;">
        <li style="margin-bottom: 10px;">
            <a href="{{ url('/solicitud') }}">Registrar estudiante</a>
        </li>
        <li style="margin-bottom: 10px;">
            <a href="{{ url('/facultades/crear') }}">Crear facultad</a>
        </li>
        <li style="margin-bottom: 10px;">
            <a href="{{ url('/estudiantes') }}">Listado de estudiantes</a>
        </li>
    </ul>
</nav>

        @if (Route::has('login'))
            <div class="h-14.5 hidden lg:block"></div>
        @endif
    </body>
</html>
