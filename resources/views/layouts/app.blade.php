<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Préstamos de Equipos')</title>
    <style>
        body { max-width: 1000px; margin: 24px auto; padding: 0 16px; font-family: Arial, sans-serif; }
        nav { margin-bottom: 20px; }
        nav a { margin-right: 12px; }
        .flash { background: #e8f7ee; border: 1px solid #9bd3ae; padding: 10px; margin: 12px 0; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('prestamos.index') }}">Préstamos</a>
    </nav>

    @if (session('ok'))
        <div class="flash">{{ session('ok') }}</div>
    @endif

    @yield('content')
</body>
</html>