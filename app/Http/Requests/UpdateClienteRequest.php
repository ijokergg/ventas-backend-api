<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateClienteRequest extends FormRequest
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
        'id_usuario' => [
            'required',
            'exists:usuarios,id_usuario'
        ],

        'telefono' => [
            'nullable',
            'max:20'
        ],

        'direccion' => [
            'nullable'
        ],

        'estado' => [
            'boolean'
        ]
    ];
}
}
