<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plantilla</title>
</head>
<body>
    <h1>Plantilla</h1>
    <hr>
    <nav>
  {{--       <a href="{{route('pendientes') }}">Pendientes</a>
        <a href="{{route('completadas') }}">Completadas</a>
        <a href="{{route('resumen') }}">Resumen</a> --}}
    </nav>
    <header>
        @yield('apartado')
    </header>
</body>
</html>