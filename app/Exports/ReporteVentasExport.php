<?php

namespace App\Exports;

use App\Models\DetalleVenta;
use Maatwebsite\Excel\Concerns\FromCollection;

class ReporteVentasExport implements FromCollection
{
    public function collection()
    {
        return DetalleVenta::with('producto')
            ->get()
            ->groupBy('id_producto')
            ->map(function ($items) {

                return [
                    'Producto' => $items->first()->producto->nombre,
                    'Cantidad Vendida' => $items->sum('cantidad'),
                    'Total Vendido' => $items->sum('subtotal')
                ];
            })
            ->values();
    }
}