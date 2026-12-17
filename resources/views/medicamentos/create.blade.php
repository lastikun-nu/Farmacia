@extends('layouts.app')

@section('titulo', 'Nueva bebida')

@section('contenido')
    <h1>Crear nuevo medicamento</h1>
    <form action={{ route('medicamentos.store') }} method="POST">
        @csrf
        @include('medicamentos._form')
        <button type="submit">Crear</button>
    </form>
@endsection