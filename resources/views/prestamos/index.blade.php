@extends('layouts.app')

@section('title', 'Préstamos de Equipos')

@section('content')
    <h1>Préstamos de Equipos y Sala de Cómputo</h1>
    <p>Listado inicial de Semana 2 (la conexión real a base de datos llega en la siguiente etapa).</p>
    <p><a href="{{ route('prestamos.create') }}">+ Nuevo préstamo</a></p>
@endsection