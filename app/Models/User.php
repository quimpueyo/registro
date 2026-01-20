<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Modelo Eloquent que representa la tabla 'users'.
 * - $fillable: campos asignables en masa.
 * - $hidden: campos que no se mostrarán en JSON/arrays (ej. password).
 * - $casts: conversiones automáticas de tipos.
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Campos que se pueden asignar con User::create([...])
    protected $fillable = [
        'username',
        'first_name',
        'last_name',
        'email',
        'password',
        'role',
    ];

    // Campos ocultos al serializar (por seguridad)
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Casts (ej. fechas)
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}