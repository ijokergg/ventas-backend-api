<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEntradaInventarioRequest extends FormRequest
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

            'cantidad' => [
                'required',
                'integer',
                'min:1'
            ]
        ];
    }
}