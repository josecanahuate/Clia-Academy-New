<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArchivoMensaje extends Model
{
    protected $table = 'archivos_messenger';

    protected $fillable = ['message_id', 'user_id', 'nombre_archivo', 'tipo_documento', 'ruta_documento', 'peso_archivo'];
}
