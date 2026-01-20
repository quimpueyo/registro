<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration que crea/define la tabla 'users' usada por Laravel.
 * Añade username, first_name, last_name y role según el enunciado.
 */
class CreateUsersTable extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id(); // PK
            $table->string('username')->unique(); // nombre de usuario único
            $table->string('first_name')->nullable(); // nombre
            $table->string('last_name')->nullable(); // apellidos
            $table->string('email')->unique(); // email
            $table->timestamp('email_verified_at')->nullable(); // verificación email
            $table->string('password'); // contraseña (se guardará cifrada)
            $table->string('role')->default('user'); // rol: 'admin' o 'user'
            $table->rememberToken(); // token para "remember me"
            $table->timestamps(); // created_at, updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('users');
    }
}