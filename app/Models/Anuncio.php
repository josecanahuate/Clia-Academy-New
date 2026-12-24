<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anuncio extends Model
{
    protected $table = 'anuncios_clia';

    protected $fillable = ['titulo', 'contenido', 'nombre_archivo', 'tipo_archivo', 'ruta_anuncios', 'user_id'];
}
