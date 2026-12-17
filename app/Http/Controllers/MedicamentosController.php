<?php

namespace App\Http\Controllers;

use App\Models\Medicamentos;
use Illuminate\Http\Request;

class MedicamentosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $medicamentos = Medicamentos::orderBy('nombre')->get();
        return(view('medicamentos.index', compact('medicamentos')));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
    }

    /**
     * Display the specified resource.
     */
    public function show(Medicamentos $medicamento)
    {
        return view('medicamentos.show', compact('medicamento'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Medicamentos $medicamentos)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Medicamentos $medicamentos)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Medicamentos $medicamentos)
    {
        //
    }

    public function reglas(){
        return[
            'nombre' => ['required', 'string', 'max:255'],
            'laboratorio' => ['required', 'string', 'max:255'],
            'precio' => ['required', 'numeric', 'min:0'],
            'receta' => ['required'],
            'stock' => ['required', 'integer', 'min:0']
        ];
    }
}
