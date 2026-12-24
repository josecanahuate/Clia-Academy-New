<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('formulario_matricula', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); #Delete-> Se deben mantener algunas info para informes
            // Estudiante
            $table->string('nombre_estudiante', 150);
            $table->unsignedTinyInteger('edad_estudiante');
            $table->string('fecha_nacimiento', 150);
            $table->string('cedula_estudiante', 20)->unique()->nullable();
            $table->string('nacionalidad_estudiante', 100);
            $table->string('residencia_estudiante', 255);
            // Información Madre
            $table->string('nombre_madre', 150)->nullable();
            $table->string('nacionalidad_madre', 100)->nullable();
            $table->string('cedula_madre', 20)->unique()->nullable();
            $table->string('residencia_madre', 255)->nullable();
            $table->string('tel_residencia_madre', 20)->nullable();
            $table->string('celular_madre', 20)->nullable();
            $table->string('email_madre', 255)->unique()->nullable();
            $table->enum('estatus_marital_madre', ['Casados', 'Unidos', 'Separados', 'Divorciados', 'Viuda', 'Soltera'])->nullable();

            $table->string('lugar_trabajo_madre', 255)->nullable();
            $table->string('tel_trabajo_madre', 20)->nullable();
            $table->string('ocupacion_madre', 150)->nullable();

            // Información Padre
            $table->string('nombre_padre', 150)->nullable();
            $table->string('nacionalidad_padre', 100)->nullable();
            $table->string('cedula_padre', 20)->unique()->nullable();
            $table->string('residencia_padre', 255)->nullable();
            $table->string('tel_residencia_padre', 20)->nullable();
            $table->string('celular_padre', 20)->nullable();
            $table->string('email_padre', 100)->unique()->nullable();
            $table->enum('estatus_marital_padre', ['Casados', 'Unidos', 'Separados', 'Divorciados', 'Viudo', 'Soltero'])->nullable();
            $table->string('lugar_trabajo_padre', 255)->nullable();
            $table->string('tel_trabajo_padre', 20)->nullable();
            $table->string('ocupacion_padre', 150)->nullable();
            $table->string('firma', 200);

            // Información Estudiantil
            $table->integer('anio_escolar')->nullable();
            $table->enum('grado_nuevo', ['PRE-KINDER', 'KINDER', 'PRIMER GRADO', 'SEGUNDO GRADO', 'TERCER GRADO', 'CUARTO GRADO', 'QUINTO GRADO', 'SEXTO GRADO']);
            $table->enum('grado_anterior', ['INGRESO POR PRIMERA VEZ', 'PRE-KINDER', 'KINDER', 'PRIMER GRADO', 'SEGUNDO GRADO', 'TERCER GRADO', 'CUARTO GRADO', 'QUINTO GRADO']);

            $table->string('escuela_procedencia', 255)->nullable();
            $table->text('motivo_cambio')->nullable();
            $table->boolean('condicion_especial')->default(false); // Columna booleana
            $table->text('comentario_diganostico')->nullable();
            $table->text('comentario_tratamiento')->nullable();
            /* Diagnostico terapia - Diagnostico*/
            #$table->text('ruta_diagnostico')->nullable();
            $table->boolean('adecuacion_especial')->default(false); // Columna booleana
            $table->text('comentario_adecuacion')->nullable();

            // Contacto Responsable Retiro Escuela
            $table->text('responsable_retiro');
            $table->string('cedula_responsable_retiro', 20);
            $table->string('celular_responsable_retiro', 20);
            //Contacto Emergencia 1
            $table->string('emergencia_uno', 150);
            $table->string('celular_emergencia_uno', 20);
            //Contacto Emergencia 2
            $table->string('emergencia_dos', 150);
            $table->string('celular_emergencia_dos', 20);
            // Autorizacion Clia
            $table->boolean('tratamiento')->default(false); // Columna booleana
            $table->boolean('uso_fotos')->default(false); // Columna booleana
            #$table->text('comprobante_pago');
            $table->boolean('aprobado');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formulario_matricula');
    }
};
