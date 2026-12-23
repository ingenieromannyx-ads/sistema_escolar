

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('importar_calificaciones', function (Blueprint $table) {
            $table->id();

            // Datos del alumno
            $table->string('clave_seguridad', 50)->unique();
            $table->string('nombre', 100);
            $table->string('apellido_paterno', 100);
            $table->string('apellido_materno', 100)->nullable();
            $table->unsignedTinyInteger('grado');
            $table->string('grupo', 10);

            // Calificaciones de los seis semestres
            $materias = [
                'espanol',
                'matematicas',
                'ciencias',
                'formacion_civica',
                'historia',
                'geografia',
                'ingles',
                'educacion_fisica',
            ];

            for ($semestre = 1; $semestre <= 6; $semestre++) {
                foreach ($materias as $materia) {
                    $table->decimal(
                        $materia . '_sem' . $semestre,
                        4,
                        2
                    )->nullable();
                }
            }

            // Promedio
            $table->decimal('promedio', 4, 2)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('importar_calificaciones');
    }
};
