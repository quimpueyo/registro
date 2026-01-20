<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

/**
 * Controlador de administración para usuarios.
 * - index(): devuelve listado con Usuario, Nombre, Apellidos, Email, Rol.
 * Está protegido por el middleware admin en las rutas.
 */
class UserController extends Controller
{
    // Muestra listado de usuarios con los campos solicitados
    public function index()
    {
        $users = User::select('username', 'first_name', 'last_name', 'email', 'role')->get();
        return view('admin.users', compact('users')); // resources/views/admin/users.blade.php
    }
}