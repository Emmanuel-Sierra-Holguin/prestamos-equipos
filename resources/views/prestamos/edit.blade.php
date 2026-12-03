@extends('layouts.app')

@section('title', 'Editar Préstamo')

@section('content')
    <h1>Editar Préstamo</h1>

    <form action="{{ route('prestamos.update', $prestamo) }}" method="POST">
        @method('PUT')
        @include('prestamos._form', [
            'prestamo' => $prestamo,
            'buttonText' => 'Actualizar préstamo',
        ])
    </form>

    <p>
        <a href="{{ route('prestamos.index') }}">Volver al listado</a>
    </p>
@endsection