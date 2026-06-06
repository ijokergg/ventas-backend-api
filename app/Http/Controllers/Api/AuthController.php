<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Hash;

use App\Models\User;

class AuthController extends Controller
{

    // =====================================
    // LOGIN
    // =====================================

    public function login(Request $request)
    {

        $credentials = $request->only(
            'email',
            'password'
        );

        // VALIDAR LOGIN
        if (!$token = Auth::attempt($credentials)) {

            return response()->json([

                'message' =>
                'Credenciales incorrectas'

            ], 401);

        }

        $user = Auth::user();

        // =====================================
        // OBTENER MODULOS
        // =====================================

        $modulos = DB::table(
            'gestion_ventas.usuario_modulo as um'
        )
        ->join(
            'gestion_ventas.modulos as m',
            'm.id_modulo',
            '=',
            'um.id_modulo'
        )
        ->where(
            'um.id_usuario',
            $user->id_usuario
        )
        ->where(
            'm.activo',
            true
        )
        ->orderBy(
            'm.orden_menu',
            'ASC'
        )
        ->select(

            'm.id_modulo',

            'm.nombre',

            'm.icono',

            'm.ruta',

            'm.categoria',

            'm.orden_menu',

            'm.activo'

        )
        ->get();

        return response()->json([

            'token' => $token,

            'user' => [

                'id_usuario' =>
                $user->id_usuario,

                'id_rol' =>
                $user->id_rol,

                'name' =>
                $user->name,

                'email' =>
                $user->email,

                'foto' =>
                $user->foto,

                'modulos' =>
                $modulos

            ]

        ]);

    }

    // =====================================
    // PROFILE
    // =====================================

    public function profile()
    {

        $user = Auth::user();

        // =====================================
        // OBTENER MODULOS
        // =====================================

        $modulos = DB::table(
            'gestion_ventas.usuario_modulo as um'
        )
        ->join(
            'gestion_ventas.modulos as m',
            'm.id_modulo',
            '=',
            'um.id_modulo'
        )
        ->where(
            'um.id_usuario',
            $user->id_usuario
        )
        ->where(
            'm.activo',
            true
        )
        ->orderBy(
            'm.orden_menu',
            'ASC'
        )
        ->select(

            'm.id_modulo',

            'm.nombre',

            'm.icono',

            'm.ruta',

            'm.categoria',

            'm.orden_menu',

            'm.activo'

        )
        ->get();

        return response()->json([

            'id_usuario' =>
            $user->id_usuario,

            'id_rol' =>
            $user->id_rol,

            'name' =>
            $user->name,

            'email' =>
            $user->email,

            'foto' =>
            $user->foto,

            'modulos' =>
            $modulos

        ]);

    }

    // =====================================
    // REGISTER
    // =====================================

    public function register(Request $request)
    {

        $request->validate([

            'name' =>
            'required',

            'email' =>
            'required|email|unique:usuarios,email',

            'password' =>
            'required|min:6'

        ]);

        $user = User::create([

            'id_rol' => 3,

            'name' =>
            $request->name,

            'email' =>
            $request->email,

            'password' =>
            Hash::make($request->password),

            'foto' =>
            null

        ]);

        // =====================================
        // ASIGNAR MODULO CLIENTES
        // =====================================

        DB::table(
            'gestion_ventas.usuario_modulo'
        )->insert([

            'id_usuario' =>
            $user->id_usuario,

            'id_modulo' => 2

        ]);

        return response()->json([

            'message' =>
            'Usuario registrado correctamente',

            'user' => $user

        ], 201);

    }

}