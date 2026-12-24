<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeccionInformativa extends Model
{
    protected $table = 'secciones_informativas';

    protected $fillable = ['clave', 'titulo', 'contenido'];

    /** Líneas no vacías del contenido (se muestran como lista). */
    public function lineas(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $this->contenido))));
    }
}
