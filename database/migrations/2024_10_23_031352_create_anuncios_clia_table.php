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
        Schema::create('anuncios_clia', function (Blueprint $table) {
            $table->id();
            $table->string('titulo', 100); // Título del anuncio
            $table->string('contenido', 60); // Subtítulo del anuncio
            $table->string('nombre_archivo'); // Nombre del archivo de la imagen
            $table->string('tipo_archivo'); // Tipo de archivo (ej. jpg, png)
            $table->string('ruta_anuncios'); // Ruta de almacenamiento del archivo
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Relación con el usuario
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anuncios_clia');
    }
};
