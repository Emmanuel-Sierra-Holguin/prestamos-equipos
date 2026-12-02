@extends('layouts.app')

@section('title', 'Registrar Préstamo')

@section('content')
    <h1>Registrar Préstamo</h1>

    <form action="{{ route('prestamos.store') }}" method="POST">
        @csrf

        <div>
            <label for="codigo_equipo">Código de equipo / puesto:</label><br>
            <input id="codigo_equipo" type="text" name="codigo_equipo" value="{{ old('codigo_equipo') }}" required>
        </div><br>

        <div>
            <label for="equipo_o_sala">Equipo o sala de cómputo:</label><br>
            <input id="equipo_o_sala" type="text" name="equipo_o_sala" value="{{ old('equipo_o_sala') }}" required>
        </div><br>

        <div>
            <label for="solicitante">Solicitante:</label><br>
            <input id="solicitante" type="text" name="solicitante" value="{{ old('solicitante') }}" required>
        </div><br>

        <button type="submit">Guardar</button>
        <a href="{{ route('prestamos.index') }}">Volver</a>
    </form>
@endsection