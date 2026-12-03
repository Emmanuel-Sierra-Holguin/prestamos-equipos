@extends('layouts.app')

@section('title', 'Préstamos de Equipos')

@section('content')
    <h1>Préstamos de Equipos y Sala de Cómputo</h1>

    <div style="display: flex; gap: 12px; align-items: center; justify-content: space-between; margin-bottom: 14px; flex-wrap: wrap;">
        <a href="{{ route('prestamos.create') }}">+ Nuevo préstamo</a>

        <form method="GET" action="{{ route('prestamos.index') }}" style="display: flex; gap: 8px; align-items: center; flex: 1; max-width: 520px;">
            <input
                type="text"
                name="q"
                value="{{ $q ?? '' }}"
                placeholder="Buscar por código, equipo o solicitante"
                style="flex: 1; min-width: 320px; padding: 7px 10px;"
            >
            <button type="submit">Buscar</button>
            @if (!empty($q))
                <a href="{{ route('prestamos.index') }}">Limpiar</a>
            @endif
        </form>
    </div>

    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Código</th>
                <th>Equipo o Sala</th>
                <th>Solicitante</th>
                <th>Ficha / Área</th>
                <th>Acciones</th>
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
                    <td style="white-space: nowrap;">
                        <a href="{{ route('prestamos.edit', $prestamo) }}">Editar</a>

                        <form
                            action="{{ route('prestamos.destroy', $prestamo) }}"
                            method="POST"
                            style="display: inline; margin-left: 8px;"
                            onsubmit="return confirm('¿Eliminar este registro de préstamo?')"
                        >
                            @csrf
                            @method('DELETE')
                            <button type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No hay préstamos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 16px;">
        {{ $prestamos->links() }}
    </div>
@endsection