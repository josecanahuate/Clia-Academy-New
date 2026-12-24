<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evento extends Model
{
    protected $fillable = ['titulo', 'descripcion', 'fecha', 'hora', 'user_id'];

    protected function casts(): array
    {
        return ['fecha' => 'date'];
    }
}
