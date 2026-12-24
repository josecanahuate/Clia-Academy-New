<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FormularioMatricula extends Model
{
    protected $table = 'formulario_matricula';

    /** user_id, aprobado y observacion nunca se asignan desde la petición. */
    protected $guarded = ['id', 'user_id', 'aprobado', 'observacion'];

    protected function casts(): array
    {
        return [
            'fecha_nacimiento' => 'date',
            'condicion_especial' => 'boolean',
            'adecuacion_especial' => 'boolean',
            'tratamiento' => 'boolean',
            'uso_fotos' => 'boolean',
            'aprobado' => 'boolean',
            'anio_escolar' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function documentos(): HasMany
    {
        return $this->hasMany(DocumentoFormulario::class, 'formulario_id');
    }
}
