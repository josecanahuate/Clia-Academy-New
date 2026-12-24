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
        Schema::create('documentos_formulario', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('formulario_id');
            $table->unsignedBigInteger('user_id');
            $table->string('nombre_archivo'); // Nombre del archivo de la imagen            
            $table->string('tipo_documento'); // Tipo de archivo (ej. jpg, png)
            $table->string('ruta_documento'); // Ruta donde se almacenará el archivo
            $table->string('categoria_documento')->default('unknown');
            $table->foreign('formulario_id')->references('id')->on('formulario_matricula')->onDelete('cascade'); // Relación con el Formulario
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade'); // Relación con el usuario
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documentos_formulario');
    }
};
