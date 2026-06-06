<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Venta;
use App\Models\DetalleVenta;
use App\Models\Producto;
use Tymon\JWTAuth\Facades\JWTAuth;

class VentaController extends Controller
{
    public function index()
    {
        return Venta::with('cliente')->get();
    }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {

            $user = JWTAuth::parseToken()->authenticate();

            if (!$user) {
                return response()->json(['message' => 'No autenticado'], 401);
            }

            if (!$request->detalles || count($request->detalles) == 0) {
                return response()->json(['message' => 'Debe enviar detalles'], 422);
            }

            $productos = Producto::whereIn(
                'id_producto',
                collect($request->detalles)->pluck('id_producto')
            )->get()->keyBy('id_producto');

            foreach ($request->detalles as $item) {

                $producto = $productos[$item['id_producto']] ?? null;

                if (!$producto) {
                    throw new \Exception("Producto no existe");
                }

                if ($producto->stock < $item['cantidad']) {
                    throw new \Exception("Stock insuficiente en {$producto->nombre}");
                }
            }

            $venta = Venta::create([
                'id_cliente' => $request->id_cliente,
                'id_vendedor' => $user->id_usuario,
                'total' => 0
            ]);

            $total = 0;

            foreach ($request->detalles as $item) {

                $producto = $productos[$item['id_producto']];

                $subtotal = $item['cantidad'] * $producto->precio;

                DetalleVenta::create([
                    'id_venta' => $venta->id_venta,
                    'id_producto' => $item['id_producto'],
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $producto->precio,
                    'subtotal' => $subtotal
                ]);

                $producto->decrement('stock', $item['cantidad']);

                $total += $subtotal;
            }

            $venta->update(['total' => $total]);

            DB::commit();

            return response()->json([
                'message' => 'Venta registrada correctamente',
                'venta' => $venta->load('detalles')
            ]);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'message' => 'Error al registrar venta',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
