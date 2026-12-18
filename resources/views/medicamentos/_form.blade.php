<!--_form solo para que gente sabe este archivo es compartido por otro archivo-->
@if ($errors->any())
    <ul style="color:red">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif
<p>
    <label>Nombre</label>
    <input type="text" name="nombre" value="{{ old('nombre', $medicamento->nombre ?? '') }}">
</p>

<p>
    <label>Laboratorio</label>
    <input type="text" name="laboratorio" value="{{ old('laboratorio', $medicamento->laboratorio ?? '') }}">
</p>

<p>
    <label>Precio</label>
    <input type="number" name="precio" value="{{ old('precio', $medicamento->precio ?? '') }}">
</p>

<p>
    <label>Receta</label>
    <input type="checkbox" name="receta" value="1" @checked(old('receta', $medicamento->receta ?? 0) == 1)>
</p>

<p>
    <label>Stock</label>
    <input type="number" name="stock" value="{{ old('stock', $medicamento->stock ?? '') }}">
</p>
