@extends('layouts.app')

@section('titulo', $medicamento->nombre)

@section('contenido')
    <h1>{{ $medicamento->nombre }}</h1>
    <p>Laboratorio: {{ $medicamento->laboratorio }}</p>
    <p>Precio: {{ number_format($medicamento->precio, 2, ',', '.') }} €</p>
    <p>receta: {{ $medicamento->receta ? 'Si' : 'No' }}</p>
    <p>Stock: {{ $medicamento->stock}}</p>
    <a href="{{ route('medicamentos.index') }}">Volver</a>
@endsection