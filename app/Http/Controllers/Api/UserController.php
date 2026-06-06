<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    // =========================================
    // LISTAR
    // =========================================
    public function index()
    {
        $users = User::with('rol')
            ->orderBy('id_usuario', 'desc')
            ->get()
            ->map(function ($user) {
                $user->foto = $this->getFotoUrl($user->foto);
                return $user;
            });

        return response()->json($users);
    }

    // =========================================
    // CREAR
    // =========================================
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:150|unique:usuarios,email',
            'password' => 'required|min:6',
            'id_rol' => 'required|exists:roles,id_rol',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $rutaFoto = $this->uploadFoto($request);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'foto' => $rutaFoto,
            'id_rol' => $request->id_rol
        ]);

        $user->load('rol');
        $user->foto = $this->getFotoUrl($user->foto);

        return response()->json([
            'message' => 'Usuario creado correctamente',
            'user' => $user
        ], 201);
    }

    // =========================================
    // ACTUALIZAR
    // =========================================
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:150|unique:usuarios,email,' . $id . ',id_usuario',
            'id_rol' => 'required|exists:roles,id_rol',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $user = User::findOrFail($id);

        $rutaFoto = $user->foto;

        if ($request->hasFile('foto')) {

            if ($user->foto && file_exists(public_path($user->foto))) {
                unlink(public_path($user->foto));
            }

            $rutaFoto = $this->uploadFoto($request);
        }

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'id_rol' => $request->id_rol,
            'foto' => $rutaFoto
        ]);

        $user->load('rol');
        $user->foto = $this->getFotoUrl($user->foto);

        return response()->json([
            'message' => 'Usuario actualizado correctamente',
            'user' => $user
        ]);
    }

    // =========================================
    // ELIMINAR
    // =========================================
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->foto && file_exists(public_path($user->foto))) {
            unlink(public_path($user->foto));
        }

        $user->delete();

        return response()->json([
            'message' => 'Usuario eliminado correctamente'
        ]);
    }

    // =========================================
    // DESACTIVAR/ ELIMINAR LOGICO
    // =========================================
    public function estadoUsuario($id)
    {
        $user = User::findOrFail($id);

        $user->activo = !$user->activo;
        $user->save();

        return response()->json([
            'message' => $user->activo
                ? 'Usuario activado correctamente'
                : 'Usuario desactivado correctamente'
        ]);
    }

    // =========================================
    // HELPERS (IMPORTANTE)
    // =========================================
    private function uploadFoto(Request $request)
    {
        if (!$request->hasFile('foto')) return null;

        $archivo = $request->file('foto');

        $nombreArchivo = time() . '_' . uniqid() . '.' . $archivo->getClientOriginalExtension();

        $directorio = public_path('uploads');

        if (!file_exists($directorio)) {
            mkdir($directorio, 0777, true);
        }

        $archivo->move($directorio, $nombreArchivo);

        return 'uploads/' . $nombreArchivo;
    }

    private function getFotoUrl($foto)
    {
        return $foto ? asset($foto) : null;
    }
}