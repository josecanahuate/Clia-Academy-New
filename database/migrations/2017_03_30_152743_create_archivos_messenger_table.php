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
        Schema::create('archivos_messenger', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_archivo'); // Nombre del archivo de la imagen
            $table->string('tipo_documento'); // Tipo de archivo (ej. jpg, png)
            $table->string('ruta_documento'); // Ruta donde se almacenará el archivo
            $table->integer('peso_archivo'); // Peso del archivo
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('archivos_messenger');
    }
};
