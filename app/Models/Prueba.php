<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Prueba extends Model
{
    protected $table = 'pruebas';

    protected $fillable = ['user_id', 'nombre_archivo', 'tipo_documento', 'ruta_prueba', 'comentario', 'aprobado'];

    protected function casts(): array
    {
        return ['aprobado' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
