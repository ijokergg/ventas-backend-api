<?php

namespace App\Exports;

use App\Models\Inventario;
use Maatwebsite\Excel\Concerns\FromCollection;

class MovimientosExport implements FromCollection
{
    public function collection()
    {
        return Inventario::with('producto')
            ->orderByDesc('fecha')
            ->get()
            ->map(function ($movimiento) {

                return [
                    'Producto' => $movimiento->producto->nombre,
                    'Tipo Movimiento' => $movimiento->tipo_movimiento,
                    'Cantidad' => $movimiento->cantidad,
                    'Fecha' => $movimiento->fecha
                ];
            });
    }
}