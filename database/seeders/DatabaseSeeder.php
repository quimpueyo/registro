<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

/**
 * Seeder que crea un administrador inicial y un usuario normal de prueba.
 * Contraseñas cifradas con Hash::make.
 */
class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Admin inicial (usuario: admin, password: password)
        User::create([
            'username' => 'admin',
            'first_name' => 'Administrador',
            'last_name' => 'Sistema',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Usuario normal de ejemplo
        User::create([
            'username' => 'usuario1',
            'first_name' => 'Usuario',
            'last_name' => 'Uno',
            'email' => 'user1@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'user',
        ]);
    }
}