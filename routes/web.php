<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/', function () {
    return view('welcome');
});
//Orden cambiado
Route::get('/nivel1/medicamentos/stats', function(){
    return response()->json([
        'total_medicamentos' => DB::table('medicamentos')->count(),
        'media_de_precio' => DB::table('medicamentos')->avg('precio'),
    ]);
});


Route::get('/nivel1/medicamentos', function(){
    $medicamentos = DB::select('SELECT * FROM medicamentos');
    return response()->json($medicamentos);
});

Route::get('/nivel1/medicamentos/{id}', function($id){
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

Route::get('/nivel1/medicamentos/insertar', function(){
    
});