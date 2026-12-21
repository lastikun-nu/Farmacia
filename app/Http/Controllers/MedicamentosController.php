<?php

namespace App\Http\Controllers;

use App\Models\Medicamentos;
use Illuminate\Http\Request;

class MedicamentosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Medicamentos::query();
        if($request->nombre){
            $query->where('nombre', 'LIKE', '%' . $request->nombre . '%');      
        }
            $medicamentos = $query->orderBy('nombre')->paginate(3)->withQueryString();
            return(view('medicamentos.index', compact('medicamentos')));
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
    public function store(Request $request)
    {
        $datos = $request->validate($this->reglas(),[
            'nombre.required' => 'El nombre es obligatorio',
            'laboratorio.required' => 'Nombre de laboratorio es obligatorio',
            'precio.required' => 'El preico es obligatorio',
            'percio.min'=> 'El precio no puede ser menos que 0',
            'receta.required' => 'La receta es obligatorio',
            'stock.required' => 'El stock es obligatorio',
            'stock.min' => 'El stock no puede ser menos que 0'
        ]);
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
    public function update(Request $request, Medicamentos $medicamento)
    {
         $datos = $request->validate($this->reglas(),[
            'nombre.required' => 'El nombre es obligatorio',
            'laboratorio.required' => 'Nombre de laboratorio es obligatorio',
            'precio.required' => 'El preico es obligatorio',
            'percio.min'=> 'El precio no puede ser menos que 0',
            'receta.required' => 'La receta es obligatorio',
            'stock.required' => 'El stock es obligatorio',
            'stock.min' => 'El stock no puede ser menos que 0'
        ]);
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

    public function reglas(){
        return[
            'nombre' => ['required', 'string', 'max:255'],
            'laboratorio' => ['required', 'string', 'max:255'],
            'precio' => ['required', 'numeric', 'min:0'],
            'receta' => ['required', 'boolean'],
            'stock' => ['required', 'integer', 'min:0']
        ];
    }
}
