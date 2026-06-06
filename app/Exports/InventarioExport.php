<?php

namespace App\Exports;

use App\Models\Producto;
use Maatwebsite\Excel\Concerns\FromCollection;

class InventarioExport implements FromCollection
{
    public function collection()
    {
        return Producto::all()
            ->map(function ($producto) {

                return [
                    'Producto' => $producto->nombre,
                    'Stock' => $producto->stock,
                    'Precio' => $producto->precio,
                    'Valor Inventario' =>
                        $producto->stock * $producto->precio
                ];
            });
    }
}