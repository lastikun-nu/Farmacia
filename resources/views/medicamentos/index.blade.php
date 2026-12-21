@extends('layouts.app')

@section('titulo', 'Medicamentos')

@section('contenido')
    <h1>Medicamentos</h1>
    <a href="{{ route('medicamentos.create') }}">Nuevo Medicamento</a>

    @if($medicamentos->isNotEmpty())

        <form action="{{ route("medicamentos.index") }}" method="GET">
        <label>Filtro</label>
        <input type="text" name="nombre" value="{{ request('nombre') }}" placeholder="Introducir nombre">
        <select name="laboratorio">
            <option value="">Todos</option>
            @foreach ($laboratorios as $laboratorio)
            <option value="{{ $laboratorio->laboratorio }}">{{ $laboratorio->laboratorio }}</option>
            @endforeach
        </select>
        <button type="submit">Aplicar</button>
        <a href="{{ route('medicamentos.index') }}">Limpiar</a>
        </form>

        <table border="1" cellpadding="6">
            <tr>
            <th>Nombre</th>
                <th>Laboratorio</th>
                <th>Precio</th>
                <th>Receta</th>
                <th>Stock</th>
                <th>Fecha_actualiza</th>
                <th>Modificar</th>
            </tr>
            
            @foreach ($medicamentos as $medicamento)
                <tr>
                    <td>{{ $medicamento->nombre }}</td>
                    <td>{{ $medicamento->laboratorio }}</td>
                    <td>{{ number_format($medicamento->precio, 2, ',', '.') }} €</td>
                    <td>{{ $medicamento->receta ? 'Sí' : 'No' }}</td>
                    <td>{{ $medicamento->stock }}</td>
                    <td>{{ $medicamento->updated_at }}</td>
                    <td>
                        <a href="{{ route('medicamentos.show', $medicamento) }}">Ver</a>
                        <a href="{{ route('medicamentos.edit', $medicamento) }}">Editar</a>
                        <form action="{{ route('medicamentos.destroy', $medicamento->id) }}" method="POST" style="display:inline" 
                        onsubmit = "return confirm('¿Estas seguro a eliminiar este medicamento?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Borrar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
                {{ $medicamentos->links() }}
    @else
        <h1>No hay medicamentos registrado</h1>
    @endif
@endsection