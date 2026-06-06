<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{

    // =====================================
    // LISTAR ROLES
    // =====================================

    public function index()
    {

        $roles = DB::table(
            'gestion_ventas.roles'
        )
        ->where(
            'activo',
            true
        )
        ->orderBy(
            'nombre',
            'ASC'
        )
        ->select(

            'id_rol',

            'nombre',

            'activo'

        )
        ->get();

        return response()->json($roles);

    }

}