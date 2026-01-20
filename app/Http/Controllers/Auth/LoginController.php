<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Controlador de autenticación:
 * - showLoginForm(): vista de login.
 * - login(): intenta autenticar usando username + password.
 * - logout(): cierra sesión de forma segura.
 */
class LoginController extends Controller
{
    // Mostrar formulario de login
    public function showLoginForm()
    {
        return view('auth.login'); // resources/views/auth/login.blade.php
    }

    // Procesar login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Intentar autenticación con username
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            // Redirigir según rol: admin -> listado, user -> perfil
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.users');
            }

            return redirect()->route('profile');
        }

        // Credenciales incorrectas
        return back()->withErrors(['username' => 'Credenciales incorrectas.']);
    }

    // Logout seguro: invalidar sesión y token CSRF
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}