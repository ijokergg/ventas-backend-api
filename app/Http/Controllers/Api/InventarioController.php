<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEntradaInventarioRequest;
use App\Http\Requests\AjusteInventarioRequest;
use App\Http\Resources\InventarioResource;
use App\Models\Inventario;
use App\Models\Producto;
use Illuminate\Support\Facades\DB;

class InventarioController extends Controller
{
    /**
     * Listar movimientos
     */
    public function index()
    {
        $movimientos = Inventario::with('producto')
            ->orderByDesc('fecha')
            ->get();

        return InventarioResource::collection($movimientos);
    }

    /**
     * Mostrar movimiento
     */
    public function show(string $id)
    {
        $movimiento = Inventario::with('producto')
            ->findOrFail($id);

        return new InventarioResource($movimiento);
    }

    /**
     * Registrar entrada de inventario
     */
    public function entrada(StoreEntradaInventarioRequest $request)
    {
        DB::transaction(function () use ($request) {

            $producto = Producto::findOrFail(
                $request->id_producto
            );

            $producto->increment(
                'stock',
                $request->cantidad
            );

            Inventario::create([
                'id_producto' => $request->id_producto,
                'tipo_movimiento' => 'ENTRADA',
                'cantidad' => $request->cantidad,
                'fecha' => now()
            ]);
        });

        return response()->json([
            'message' => 'Entrada registrada correctamente'
        ]);
    }

    /**
     * Ajustar inventario
     */
    public function ajuste(AjusteInventarioRequest $request)
    {
        $producto = Producto::findOrFail(
            $request->id_producto
        );

        $stockActual = $producto->stock;

        $stockFisico = $request->stock_fisico;

        $diferencia = $stockFisico - $stockActual;

        DB::transaction(function () use (
            $producto,
            $stockFisico,
            $diferencia
        ) {

            $producto->update([
                'stock' => $stockFisico
            ]);

            Inventario::create([
                'id_producto' => $producto->id_producto,
                'tipo_movimiento' => 'AJUSTE',
                'cantidad' => $diferencia,
                'fecha' => now()
            ]);
        });

        return response()->json([
            'message' => 'Inventario ajustado correctamente',
            'diferencia' => $diferencia
        ]);
    }

    /**
     * Kardex por producto
     */
    public function producto(string $id)
    {
        $movimientos = Inventario::with('producto')
            ->where('id_producto', $id)
            ->orderByDesc('fecha')
            ->get();

        return InventarioResource::collection(
            $movimientos
        );
    }
}