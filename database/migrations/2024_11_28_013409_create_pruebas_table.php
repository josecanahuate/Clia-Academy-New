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
        Schema::create('pruebas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // SE DEBE ALMACENAR EL ID DEL USUARIO, NO DEL ADMINISTRADOR
            $table->string('nombre_archivo'); // Nombre del archivo de la imagen    
            $table->string('tipo_documento'); // **** Eliminar despues de probar y Migrar fresh *****      
            $table->string('ruta_prueba'); // Ruta del archivo PDF en el sistema
            $table->text('comentario')->nullable(); // Comentario del administrador
            $table->boolean('aprobado');
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade'); // Relación con el usuario
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pruebas');
    }
};
