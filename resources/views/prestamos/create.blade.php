@extends('layouts.app')

@section('title', 'Registrar Préstamo')

@section('content')
    <h1>Registrar Préstamo</h1>

    @if ($errors->any())
        <div style="background: #ffeaea; border: 1px solid #e09999; padding: 10px; margin-bottom: 12px;">
            <strong>Revisa los siguientes errores:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('prestamos.store') }}" method="POST">
        @csrf

        <div>
            <label for="codigo_equipo">Código de equipo / puesto:</label><br>
            <input id="codigo_equipo" type="text" name="codigo_equipo" value="{{ old('codigo_equipo') }}" maxlength="40" required>
        </div><br>

        <div>
            <label for="equipo_o_sala">Equipo o sala de cómputo:</label><br>
            <input id="equipo_o_sala" type="text" name="equipo_o_sala" value="{{ old('equipo_o_sala') }}" maxlength="120" required>
        </div><br>

        <div>
            <label for="solicitante">Solicitante:</label><br>
            <input id="solicitante" type="text" name="solicitante" value="{{ old('solicitante') }}" maxlength="120" required>
        </div><br>

        <div>
            <label for="ficha_o_area">Ficha / Área (opcional):</label><br>
            <input id="ficha_o_area" type="text" name="ficha_o_area" value="{{ old('ficha_o_area') }}" maxlength="40">
        </div><br>

        <button type="submit">Guardar</button>
        <a href="{{ route('prestamos.index') }}">Volver</a>
    </form>
@endsection