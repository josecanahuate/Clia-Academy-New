<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('anuncios_clia', function (Blueprint $table) {
            $table->id();
            $table->string('titulo', 60);
            $table->string('contenido', 150)->nullable();
            $table->string('nombre_archivo', 255)->nullable();
            $table->string('tipo_archivo', 100)->nullable();
            $table->string('ruta_anuncios', 255)->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('curso_veranos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_grado', 100);
            $table->string('nombre_archivo', 255);
            $table->string('tipo_archivo', 100);
            $table->string('ruta_curso', 255);
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('secciones_informativas', function (Blueprint $table) {
            $table->id();
            $table->string('clave', 50)->unique();
            $table->string('titulo', 150);
            $table->text('contenido')->nullable();
            $table->timestamps();
        });

        Schema::create('ajustes', function (Blueprint $table) {
            $table->string('clave', 50)->primary();
            $table->string('valor', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anuncios_clia');
        Schema::dropIfExists('curso_veranos');
        Schema::dropIfExists('secciones_informativas');
        Schema::dropIfExists('ajustes');
    }
};
