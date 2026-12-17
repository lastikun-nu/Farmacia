<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>@yield('titulo', 'Farmacia')</title>
</head>
<body>
    <nav><a href="{{ route('medicamentos.index') }}">Medicamentos</a></nav>

@if($medicamentos->isNotEmpty())
    <table>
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
</body>
</html>