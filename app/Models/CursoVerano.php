<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CursoVerano extends Model
{
    protected $table = 'curso_veranos';

    protected $fillable = ['nombre_grado', 'nombre_archivo', 'tipo_archivo', 'ruta_curso', 'user_id'];
}
