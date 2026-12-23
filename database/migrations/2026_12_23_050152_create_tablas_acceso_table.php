<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('administradores', function (Blueprint $table) {
            $table->id();
            $table->string('usuario', 50)->unique();
            $table->string('contrasena');
        });

        Schema::create('tutor_alumno', function (Blueprint $table) {
            $table->id();
            $table->string('usuario', 50)->unique();
            $table->string('contrasena');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tutor_alumno');
        Schema::dropIfExists('administradores');
    }
};
