<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /** Solo se eliminan estudiantes; las cuentas de administrador se desactivan. */
    public function delete(User $actor, User $user): bool
    {
        return $actor->can('admin.users.destroy') && $actor->isNot($user) && ! $user->esAdministrador();
    }

    public function toggle(User $actor, User $user): bool
    {
        return $actor->can('admin.users.update') && $actor->isNot($user);
    }

    /** A un estudiante no se le cambia el rol. */
    public function changeRole(User $actor, User $user): bool
    {
        return $actor->can('admin.users.edit') && $actor->isNot($user) && ! $user->hasRole('Estudiante');
    }
}
