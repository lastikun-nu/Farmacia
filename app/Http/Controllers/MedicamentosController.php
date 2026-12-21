<?php

namespace App\Http\Controllers;

use App\Models\Medicamentos;
use Illuminate\Http\Request;
use App\Http\Requests\MedicamentosRequest;

class MedicamentosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $laboratorios = Medicamentos::select('laboratorio')->distinct()->orderBy('laboratorio')->get();
        $query = Medicamentos::query();

        $query->when($request->nombre, function ($q, $nombre) {
            $q->where('nombre', 'LIKE', '%' . $nombre . '%');
        });

        $query->when($request->laboratorio, function ($q, $laboratorio) {
            $q->where('laboratorio', $laboratorio);
        });

            $medicamentos = $query->orderBy('nombre')->paginate(3)->withQueryString();
            return(view('medicamentos.index', compact('medicamentos','laboratorios')));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {   //Generar un objeto vacia para que no sale error en formulario
        $medicamento = new Medicamentos();
        return view('medicamentos.create', compact('medicamento'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MedicamentosRequest $request)
    {
        $datos = $request->validated();
        Medicamentos::create($datos);
        return redirect()->route('medicamentos.index')->with('mensaje', 'Medicamento creada');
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
    public function edit(Medicamentos $medicamento)
    {
        return view('medicamentos.edit', compact('medicamento'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MedicamentosRequest $request, Medicamentos $medicamento)
    {
         $datos = $request->validated();
        $medicamento-> update($datos);
        return redirect()->route('medicamentos.index')->with('mensaje', 'Medicamento modificado');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Medicamentos $medicamento)
    {
        $medicamento->delete();
        return redirect()->route('medicamentos.index')->with('mensaje', 'Medicamento eliminado');
    }
}
