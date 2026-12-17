@extends('layouts.app')

@section('titulo', 'Medicamentos')

@section('contenido')

@if($medicamentos->isNotEmpty())
    <table border="1" cellpadding="6">
        <tr>
            <th>Nombre</th>
            <th>Laboratorio</th>
            <th>Precio</th>
            <th>Receta</th>
            <th>Stock</th>
            <th>Fecha_actualiza</th>
        </tr>
        @foreach ($medicamentos as $medicamento)
        <tr>
            <td>{{$medicamento->nombre}}</td>
            <td>{{$medicamento->laboratorio}}</td>
            <td>{{$medicamento->precio}}</td>
            @if($medicamento->receta)
            <td>Si</td>
            @else
            <td>No</td>
            @endif
            <td>{{$medicamento->stock}}</td>
            <td>{{$medicamento->updated_at}}</td>
        </tr>
        @endforeach
        
    </table>
@else
<h1>No hay datos registrado!!</h1>
@endif
