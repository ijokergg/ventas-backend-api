<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClienteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            // =========================
            // CLIENTES (TODO)
            // =========================
            'id_cliente' => $this->id_cliente,
            'id_usuario' => $this->id_usuario,
            'telefono' => $this->telefono,
            'direccion' => $this->direccion,
            'estado' => $this->estado,
            'identificador' => $this->identificador,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            // =========================
            // USUARIOS (TODO)
            // =========================
            'usuario' => $this->whenLoaded('usuario', function () {
                return [
                    'id_usuario' => $this->usuario->id_usuario,
                    'id_rol' => $this->usuario->id_rol,
                    'email' => $this->usuario->email,
                    'name' => $this->usuario->name,
                    'foto' => $this->usuario->foto,
                    'activo' => $this->usuario->activo,
                    'fecha_creacion' => $this->usuario->fecha_creacion,
                ];
            }),
        ];
    }
}
