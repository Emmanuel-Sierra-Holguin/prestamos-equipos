@extends('layouts.app')

@section('title', 'Registrar Préstamo')

@section('content')
    <h1>Registrar Préstamo</h1>

    <form action="{{ route('prestamos.store') }}" method="POST">
        @include('prestamos._form', [
            'prestamo' => $prestamo,
            'buttonText' => 'Guardar préstamo',
        ])
    </form>

    <p>
        <a href="{{ route('prestamos.index') }}">Volver al listado</a>
    </p>
@endsection