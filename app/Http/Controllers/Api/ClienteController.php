<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClienteRequest;
use App\Http\Requests\UpdateClienteRequest;
use App\Http\Resources\ClienteResource;
use App\Models\Cliente;

class ClienteController extends Controller
{
    /**
     * Listar clientes
     */
    public function index()
    {
        $clientes = Cliente::with('usuario')->get();

        return ClienteResource::collection($clientes);
    }

    /**
     * Crear cliente
     */
    public function store(StoreClienteRequest $request)
    {
        $cliente = Cliente::create(
            $request->validated()
        );

        $cliente->load('usuario');

        return response()->json([
            'message' => 'Cliente creado correctamente',
            'data' => new ClienteResource($cliente)
        ], 201);
    }

    /**
     * Mostrar cliente
     */
    public function show(string $id)
    {
        $cliente = Cliente::with('usuario')
            ->findOrFail($id);

        return new ClienteResource($cliente);
    }

    /**
     * Actualizar cliente
     */
    public function update(
        UpdateClienteRequest $request,
        string $id
    ) {
        $cliente = Cliente::findOrFail($id);

        $cliente->update(
            $request->validated()
        );

        $cliente->load('usuario');

        return response()->json([
            'message' => 'Cliente actualizado correctamente',
            'data' => new ClienteResource($cliente)
        ]);
    }

    /**
     * Eliminar cliente
     */
    public function destroy(string $id)
    {
        $cliente = Cliente::findOrFail($id);

        $cliente->delete();

        return response()->json([
            'message' => 'Cliente eliminado correctamente'
        ]);
    }
}