<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/', function () {
    return view('welcome');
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