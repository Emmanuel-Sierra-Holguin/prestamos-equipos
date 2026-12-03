<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Préstamos de Equipos')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            max-width: 1100px;
            margin: 24px auto;
            padding: 0 16px;
            font-family: system-ui, -apple-system, Arial, sans-serif;
            color: #1f2937;
            background: #fafafa;
        }
        nav {
            display: flex;
            gap: 14px;
            align-items: center;
            flex-wrap: wrap;
            padding: 12px 16px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        nav a, a {
            color: #0f766e;
            text-decoration: none;
            font-weight: 500;
        }
        nav a:hover, a:hover {
            text-decoration: underline;
        }
        nav form {
            display: inline;
            margin: 0;
        }
        .flash {
            background: #ecfdf5;
            border: 1px solid #6ee7b7;
            color: #065f46;
            padding: 10px 14px;
            border-radius: 8px;
            margin-bottom: 16px;
        }
        .danger {
            background: #fef2f2;
            border: 1px solid #fca5a5;
            color: #991b1b;
            padding: 10px 14px;
            border-radius: 8px;
            margin-bottom: 16px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            border: 1px solid #e5e7eb;
            padding: 9px 12px;
            text-align: left;
        }
        th {
            background: #f3f4f6;
            font-weight: 600;
        }
        button {
            padding: 7px 12px;
            border-radius: 6px;
            border: 1px solid #d1d5db;
            background: #ffffff;
            cursor: pointer;
        }
        button:hover {
            background: #f9fafb;
        }
        input {
            padding: 7px 10px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
        }
    </style>
</head>
<body>
    <nav>
        @auth
            <a href="{{ route('prestamos.index') }}">Préstamos</a>
            <span>Hola, <strong>{{ auth()->user()->name }}</strong></span>
            @if (Route::has('profile.edit'))
                <a href="{{ route('profile.edit') }}">Perfil</a>
            @endif
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Salir</button>
            </form>
        @endauth

        @guest
            <a href="{{ route('login') }}">Iniciar sesión</a>
            <a href="{{ route('register') }}">Registrarse</a>
        @endguest
    </nav>

    @if (session('ok'))
        <div class="flash">{{ session('ok') }}</div>
    @endif

    @if (session('error'))
        <div class="danger">{{ session('error') }}</div>
    @endif

    @isset($header)
        <header style="margin-bottom: 16px;">{{ $header }}</header>
    @endisset

    <main>
        @isset($slot)
            {{ $slot }}
        @else
            @yield('content')
        @endisset
    </main>
</body>
</html>