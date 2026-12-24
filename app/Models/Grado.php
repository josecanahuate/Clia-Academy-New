<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Grado extends Model
{
    protected $table = 'grados';

    protected $fillable = ['nombre_grado', 'costo_matricula'];

    protected function casts(): array
    {
        return ['costo_matricula' => 'decimal:2'];
    }

    public function usuarios(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
