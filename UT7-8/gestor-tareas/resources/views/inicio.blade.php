<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f8;
               display: flex; justify-content: center; padding-top: 60px; }
        .tarjeta { background: #fff; padding: 32px 48px; border-radius: 8px;
                   box-shadow: 0 2px 8px rgba(0,0,0,.1); }
        h1 { color: #f53003; margin-top: 0; }
    </style>
</head>
<body>
    <div class="tarjeta">
        <h1>{{ config('app.name') }}</h1>
        <p>Mi primer proyecto con Laravel {{ app()->version() }}</p>
        <p>PHP {{ PHP_VERSION }} · Entorno: {{ app()->environment() }}</p>
        <p>Hoy es {{ now()->format('d/m/Y') }}</p>
    </div>
</body>
</html>
