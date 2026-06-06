<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\DetalleVenta;
use App\Models\Producto;
use App\Models\Inventario;

use Maatwebsite\Excel\Facades\Excel;

use App\Exports\ReporteVentasExport;
use App\Exports\ProductosMasVendidosExport;
use App\Exports\InventarioExport;
use App\Exports\MovimientosExport;

class ReporteController extends Controller
{
    /**
     * Ventas por rango de fechas
     */
    public function ventas(Request $request)
    {
        $desde = $request->query('desde');
        $hasta = $request->query('hasta');

        $detalles = DetalleVenta::with([
            'producto',
            'venta'
        ])
            ->whereHas('venta', function ($query) use ($desde, $hasta) {

                if ($desde) {
                    $query->whereDate('fecha', '>=', $desde);
                }

                if ($hasta) {
                    $query->whereDate('fecha', '<=', $hasta);
                }
            })
            ->get();

        $resultado = $detalles
            ->groupBy('id_producto')
            ->map(function ($items) {

                return [
                    'id_producto' => $items->first()->id_producto,
                    'producto' => $items->first()->producto->nombre,
                    'cantidad_vendida' => $items->sum('cantidad'),
                    'total_vendido' => $items->sum('subtotal')
                ];
            })
            ->values();

        return response()->json([
            'data' => $resultado
        ]);
    }

    /**
     * Productos más vendidos
     */
    public function productosMasVendidos()
    {
        $productos = DetalleVenta::with('producto')
            ->get()
            ->groupBy('id_producto')
            ->map(function ($items) {

                return [
                    'id_producto' => $items->first()->id_producto,
                    'producto' => $items->first()->producto->nombre,
                    'cantidad_vendida' => $items->sum('cantidad')
                ];
            })
            ->sortByDesc('cantidad_vendida')
            ->values();

        return response()->json([
            'data' => $productos
        ]);
    }

    /**
     * Inventario actual
     */
    public function inventario()
    {
        $productos = Producto::all();

        $resultado = $productos->map(function ($producto) {

            return [
                'id_producto' => $producto->id_producto,
                'nombre' => $producto->nombre,
                'stock' => $producto->stock,
                'precio' => $producto->precio,
                'valor_inventario' =>
                    $producto->stock * $producto->precio
            ];
        });

        return response()->json([
            'data' => $resultado,
            'valor_total' => $resultado->sum('valor_inventario')
        ]);
    }

    /**
     * Movimientos inventario
     */
    public function movimientos(Request $request)
    {
        $tipo = $request->query('tipo');

        $movimientos = Inventario::with('producto')
            ->when($tipo, function ($query) use ($tipo) {

                $query->where(
                    'tipo_movimiento',
                    $tipo
                );
            })
            ->orderByDesc('fecha')
            ->get();

        return response()->json([
            'data' => $movimientos
        ]);
    }

    /**
     * EXPORTAR VENTAS
     */
    public function ventasExcel()
    {
        return Excel::download(
            new ReporteVentasExport(),
            'reporte_ventas.xlsx'
        );
    }

    /**
     * EXPORTAR PRODUCTOS MAS VENDIDOS
     */
    public function productosMasVendidosExcel()
    {
        return Excel::download(
            new ProductosMasVendidosExport(),
            'productos_mas_vendidos.xlsx'
        );
    }

    /**
     * EXPORTAR INVENTARIO
     */
    public function inventarioExcel()
    {
        return Excel::download(
            new InventarioExport(),
            'inventario.xlsx'
        );
    }

    /**
     * EXPORTAR MOVIMIENTOS
     */
    public function movimientosExcel()
    {
        return Excel::download(
            new MovimientosExport(),
            'movimientos.xlsx'
        );
    }
}