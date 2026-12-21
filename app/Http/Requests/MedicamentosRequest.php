<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class MedicamentosRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
             'nombre' => ['required', 'string', 'max:255'],
            'laboratorio' => ['required', 'string', 'max:255'],
            'precio' => ['required', 'numeric', 'min:0'],
            'receta' => ['required', 'boolean'],
            'stock' => ['required', 'integer', 'min:0']
        ];
    }
    
    public function messages():array
    {
        return[
            'nombre.required' => 'El nombre es obligatorio',
            'laboratorio.required' => 'Nombre de laboratorio es obligatorio',
            'precio.required' => 'El preico es obligatorio',
            'percio.min'=> 'El precio no puede ser menos que 0',
            'receta.required' => 'La receta es obligatorio',
            'stock.required' => 'El stock es obligatorio',
            'stock.min' => 'El stock no puede ser menos que 0'
        ];
    }
}
