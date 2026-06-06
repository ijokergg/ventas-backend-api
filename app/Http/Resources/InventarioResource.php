<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InventarioResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [

            'id_movimiento' => $this->id_movimiento,

            'tipo_movimiento' => $this->tipo_movimiento,

            'cantidad' => $this->cantidad,

            'fecha' => $this->fecha,

            'producto' => [

                'id_producto' => $this->producto->id_producto,

                'nombre' => $this->producto->nombre,

                'stock' => $this->producto->stock,

                'precio' => $this->producto->precio,
            ]
        ];
    }
}