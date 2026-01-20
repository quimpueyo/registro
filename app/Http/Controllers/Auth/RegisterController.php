<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

/**
 * Controlador de registro:
 * - showRegistrationForm(): devuelve la vista de registro.
 * - register(): valida datos, cifra la contraseña y crea el usuario.
 */
class RegisterController extends Controller
{
    // Mostrar formulario de registro
    public function showRegistrationForm()
    {
        return view('auth.register'); // resources/views/auth/register.blade.php
    }

    // Procesar registro: valida, cifra password y crea usuario (role = 'user' por defecto)
    public function register(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string|unique:users,username',
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        // Crea el usuario y cifra la contraseña con Hash::make (bcrypt por defecto)
        $user = User::create([
            'username' => $data['username'],
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']), // cifrado obligatorio
            'role' => 'user',
        ]);

        // Loguear al usuario creado y redirigir a su perfil
        Auth::login($user);

        return redirect()->route('profile');
    }
}