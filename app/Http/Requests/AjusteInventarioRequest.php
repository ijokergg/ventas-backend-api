<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AjusteInventarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'id_producto' => [
                'required',
                'exists:productos,id_producto'
            ],

            'stock_fisico' => [
                'required',
                'integer',
                'min:0'
            ]
        ];
    }
}