<?php

namespace App\Events;

use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;

class EstudianteMatriculado
{
    use Dispatchable;

    public function __construct(public User $usuario) {}
}
