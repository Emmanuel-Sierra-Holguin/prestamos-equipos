@extends('layouts.app')

@section('title', 'Préstamos de Equipos')

@section('content')
    <h1>Préstamos de Equipos y Sala de Cómputo</h1>
    <p><a href="{{ route('prestamos.create') }}">+ Nuevo préstamo</a></p>

    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Código</th>
                <th>Equipo o Sala</th>
                <th>Solicitante</th>
                <th>Ficha / Área</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($prestamos as $prestamo)
                <tr>
                    <td>{{ $prestamo->id }}</td>
                    <td>{{ $prestamo->codigo_equipo }}</td>
                    <td>{{ $prestamo->equipo_o_sala }}</td>
                    <td>{{ $prestamo->solicitante }}</td>
                    <td>{{ $prestamo->ficha_o_area ?? 'No especificada' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No hay préstamos registrados todavía.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 16px;">
        {{ $prestamos->links() }}
    </div>
@endsection