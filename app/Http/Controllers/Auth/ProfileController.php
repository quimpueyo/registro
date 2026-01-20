<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * Controlador para ver/editar el perfil del usuario autenticado.
 * - show(): muestra formulario con los datos personales.
 * - update(): valida y actualiza nombre, apellidos, email y opcionalmente contraseña.
 */
class ProfileController extends Controller
{
    // Mostrar formulario de perfil
    public function show()
    {
        $user = Auth::user();
        return view('user.profile', compact('user')); // resources/views/user/profile.blade.php
    }

    // Actualizar perfil
    public function update(Request $request)
    {
        $user = Auth::user();

        // Validación: email único excepto para el propio usuario; password opcional
        $data = $request->validate([
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'password' => 'nullable|min:6|confirmed',
        ]);

        // Asignar cambios
        $user->first_name = $data['first_name'];
        $user->last_name = $data['last_name'];
        $user->email = $data['email'];

        // Si se proporciona nueva contraseña, cifrar antes de guardar
        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return back()->with('success', 'Perfil actualizado correctamente.');
    }
}