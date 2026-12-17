@extends('layouts.app')

@section('titulo', 'Nueva bebida')

@section('contenido')
    <h1>Actualizar medicamento</h1>
    <form action={{ route('medicamentos.update',$medicamento) }} method="POST">
        @csrf
        @method('PUT')
        @include('medicamentos._form')
        <button type="submit">Guardar</button>
    </form>
@endsection