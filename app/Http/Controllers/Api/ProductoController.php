<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;
use App\Http\Resources\ProductoResource;
use App\Models\Producto;

class ProductoController extends Controller
{
    /**
     * Listar productos
     */
    public function index()
    {
        $productos = Producto::all();

        return ProductoResource::collection($productos);
    }

    /**
     * Crear producto
     */
    public function store(StoreProductoRequest $request)
    {
        $producto = Producto::create(
            $request->validated()
        );

        return response()->json([
            'message' => 'Producto creado correctamente',
            'data' => new ProductoResource($producto)
        ], 201);
    }

    /**
     * Mostrar un producto
     */
    public function show(string $id)
    {
        $producto = Producto::findOrFail($id);

        return new ProductoResource($producto);
    }

    /**
     * Actualizar producto
     */
    public function update(UpdateProductoRequest $request, string $id)
    {
        $producto = Producto::findOrFail($id);

        $producto->update(
            $request->validated()
        );

        return response()->json([
            'message' => 'Producto actualizado correctamente',
            'data' => new ProductoResource($producto)
        ]);
    }

    /**
     * Eliminar producto
     */
    public function destroy(string $id)
    {
        $producto = Producto::findOrFail($id);

        $producto->delete();

        return response()->json([
            'message' => 'Producto eliminado correctamente'
        ]);
    }
}