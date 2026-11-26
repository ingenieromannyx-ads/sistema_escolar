<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registro_calificaciones', function (Blueprint $table) {

            // Identificación del alumno
            $table->id();
            $table->string('clave_seguridad', 50)->unique();
            $table->string('nombre', 100);
            $table->string('apellido_paterno', 100);
            $table->string('apellido_materno', 100);
            $table->unsignedTinyInteger('grado');
            $table->string('grupo', 5);

            // Calificaciones de los seis semestres
            $materias = [
                'espanol',
                'matematicas',
                'ciencias',
                'formacion_civica',
                'historia',
                'geografia',
                'ingles',
                'educacion_fisica'
            ];

            foreach ($materias as $materia) {
                for ($semestre = 1; $semestre <= 6; $semestre++) {
                    $table->decimal(
                        $materia . '_sem' . $semestre,
                        5,
                        2
                    )->nullable();
                }
            }

            // Promedios de las ocho materias
            foreach ($materias as $materia) {
                $table->decimal($materia, 5, 2)->nullable();
            }

            // Promedio general del alumno
            $table->decimal('promedio', 5, 2)->nullable();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registro_calificaciones');
    }
};
