<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('formulario_matricula', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('nombre_estudiante', 150);
            $table->unsignedTinyInteger('edad_estudiante');
            $table->date('fecha_nacimiento')->nullable(); // nulo solo si un dato histórico no se pudo interpretar
            $table->string('cedula_estudiante', 20)->nullable()->index();
            $table->string('nacionalidad_estudiante', 100);
            $table->string('residencia_estudiante', 255);

            // Los datos de padres no son únicos: varios hermanos comparten madre y padre.
            foreach (['madre', 'padre'] as $p) {
                $table->string("nombre_$p", 150)->nullable();
                $table->string("nacionalidad_$p", 100)->nullable();
                $table->string("cedula_$p", 20)->nullable()->index();
                $table->string("residencia_$p", 255)->nullable();
                $table->string("tel_residencia_$p", 20)->nullable();
                $table->string("celular_$p", 20)->nullable();
                $table->string("email_$p", 150)->nullable();
                $table->string("estatus_marital_$p", 20)->nullable();
                $table->string("lugar_trabajo_$p", 255)->nullable();
                $table->string("tel_trabajo_$p", 20)->nullable();
                $table->string("ocupacion_$p", 150)->nullable();
            }

            $table->string('firma', 200);
            $table->unsignedSmallInteger('anio_escolar')->nullable()->index();
            $table->string('grado_nuevo', 30);
            $table->string('grado_anterior', 30);
            $table->string('escuela_procedencia', 255)->nullable();
            $table->text('motivo_cambio')->nullable();
            $table->boolean('condicion_especial')->default(false);
            $table->text('comentario_diganostico')->nullable();
            $table->text('comentario_tratamiento')->nullable();
            $table->boolean('adecuacion_especial')->default(false);
            $table->text('comentario_adecuacion')->nullable();
            $table->string('responsable_retiro', 255);
            $table->string('cedula_responsable_retiro', 20);
            $table->string('celular_responsable_retiro', 20);
            $table->string('emergencia_uno', 150);
            $table->string('celular_emergencia_uno', 20);
            $table->string('emergencia_dos', 150);
            $table->string('celular_emergencia_dos', 20);
            $table->boolean('tratamiento')->default(false);
            $table->boolean('uso_fotos')->default(false);
            $table->boolean('aprobado')->default(false);
            $table->text('observacion')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('formulario_matricula');
    }
};
