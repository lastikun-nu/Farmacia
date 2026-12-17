<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Models\Medicamentos;
use App\Http\Controllers\MedicamentosController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/nivel1/medicamentos', function(){
    $medicamentos = DB::select('SELECT * FROM medicamentos');
    return response()->json($medicamentos);
});

Route::get('/nivel1/medicamentos/id/{id}', function($id){
    $medicamento = DB::select('SELECT * FROM medicamentos WHERE id = ?', [$id]);
    return response()->json($medicamento);
});

Route::get('/nivel1/medicamentos/laboratorio/{laboratorio}', function($laboratorio){
    $medicamentos = DB::select('SELECT * FROM medicamentos WHERE laboratorio LIKE ? ', ['%' . $laboratorio . '%']);
    return response()->json($medicamentos);
});

Route::get('/nivel1/medicamentos/baratos/{precio}', function($precio){
    $medicamentos = DB::select('SELECT * FROM medicamentos WHERE precio <= ? ORDER BY precio ASC', [$precio]);
    return response()->json($medicamentos);
});

Route::get('/nivel1/medicamentos/stats', function(){
    $total = DB::select('SELECT COUNT(*) AS Total_Medicamentos FROM medicamentos');
    $precioMedia = DB::select('SELECT AVG(precio) AS Precio_Promedia FROM medicamentos');
    return response()->json([
        //Coger primer datos de array(array[0])
        'total' => $total[0]->Total_Medicamentos,
        'precioMedia' => $precioMedia[0]->Precio_Promedia
    ]);
});


Route::get('/nivel1/medicamentos/insertar', function(){
    DB::insert('INSERT INTO medicamentos(nombre, laboratorio, precio, receta, stock, created_at, updated_at) VALUES(?,?,?,?,?,?,?)',["Naproxeno", "Cinfa", "3.25", true, "75", now(), now()]);
    return "Medicamento nueva creada";
});

Route::get('/nivel1/medicamentos/actualizar/{id}/{precio}', function($id, $precio){
    DB::update('UPDATE medicamentos SET precio = ?, updated_at = ? WHERE id = ?',[$precio, now(),$id]);
    return "Precio de medicamento actualizado";
});

Route::get('/nivel1/medicamentos/eliminar/{id}', function($id){
    DB::delete('DELETE FROM medicamentos WHERE id = ?', [$id]);
    return "Medicamento eliminado";
});

//Nivel 2
Route::get('/nivel2/medicamentos', function(){
    $medicamentos = DB::table('medicamentos')->get();
    return response()->json($medicamentos);
});

Route::get('/nivel2/medicamentos/id/{id}', function($id){
    $medicamento = DB::table('medicamentos')->where('id', $id)->first();
    return response()->json($medicamento);
});

Route::get('/nivel2/medicamentos/nombre/{valor}', function($valor){
    $medicamento = DB::table('medicamentos')->where('nombre', 'LIKE', "%".$valor."%")->first();
    return response()->json($medicamento);
});

Route::get('/nivel2/stats', function(){
    return response()->json([
    'Total_Medicamentos' => DB::table('medicamentos')->count(),
    'Promedio_Precio' => DB::table('medicamentos')->avg('precio'),
    'Precio_Maximo' => DB::table('medicamentos')->max('precio'),
    'Precio_Minimo' => DB::table('medicamentos')->min('precio')
    ]);
});

Route::get('/nivel2/buscar/{nombre}', function($nombre){
    $medicamentos = DB::table('medicamentos')->where('nombre', 'LIKE' , '%'.$nombre.'%')->get();
    return response()->json($medicamentos);
});



Route::get('/nivel2/medicamentos/insertar',function(){
    DB::table('medicamentos')->insert([
        'nombre'=>'Omeprazol',
        'laboratorio'=>'Cinfa',
        'precio'=>3.80,
        'receta'=>true,
        'stock'=>300,
        'created_at'=>now(),
        'updated_at'=>now()
    ]);
    return "Nuevo medicamento añadido";
});

Route::get('/nivel2/medicamentos/actualizar/{id}/{precio}', function($id,$precio){
    DB::table('medicamentos')
    ->where('id',$id)
    ->update([
        'precio'=>$precio, 
        'updated_at'=>now()
    ]);
    return "Medicamento actualizado";
});

Route::get('/nivel2/medicamentos/eliminar/{id}',function($id){
    DB::table('medicamentos')->where('id', $id)->delete();
    return "Medicamento eliminado";
});

//Nivel3
Route::get('/nivel3/medicamentos/',function(){
    $medicamentos = Medicamentos::all();
    return response()->json($medicamentos);
});

Route::get('/nivel3/medicamentos/id/{id}', function($id){
    $medicamento = Medicamentos::findOrFail($id);
    //$medicamento = Medicamentos::find($id);
    return response()->json($medicamento);
});

Route::get('/nivel3/medicamentos/filtro/{nombre}', function($nombre){
    $medicamento = Medicamentos::where('nombre', $nombre)->get();
    return response()->json($medicamento);
});

Route::get('nivel3/medicamentos/insertar',function(){
    
    $medicamento = Medicamentos::create([
    'nombre' => 'Cetirizina',
    'laboratorio' => 'Cinfa',
    'precio' => '2.95',
    'receta' => true,
    'stock' => 190,
    'created_at' => now(),
    'updated_at' => now() 
    ]);

    return "Nuevo medicamento ". $medicamento->nombre . " añadido";
});

Route::get('/nivel3/medicamentos/actualizar/{id}/{precio}', function($id,$precio){
    $medicamento = Medicamentos::findOrFail($id);
    $medicamento->precio = $precio;
    $medicamento->updated_at = now();
    $medicamento->save();
    return "Medicamento " . $medicamento->nombre . " precio actualizado";
});

Route::get('/nivel3/medicamentos/eliminar/{id}',function($id){
    $medicamento = Medicamentos::findOrFail($id);
    $medicamento->delete();
    return "Medicamento " . $medicamento->nombre . " eliminado";
});

//Ejercicios 11
Route::resource('medicamentos', MedicamentosController::class);