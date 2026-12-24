<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentoFormulario extends Model
{
    protected $table = 'documentos_formulario';

    protected $fillable = ['user_id', 'formulario_id', 'nombre_archivo', 'tipo_documento', 'ruta_documento', 'categoria_documento'];

    public function formulario(): BelongsTo
    {
        return $this->belongsTo(FormularioMatricula::class, 'formulario_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
