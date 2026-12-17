<?php

namespace App\Policies;

use App\Models\Operation;
use App\Models\User;

class OperationPolicy
{
    /** El admin ve todo; el cliente solo sus propias operaciones. */
    public function view(User $user, Operation $operation): bool
    {
        return $user->isAdmin() || (int) $operation->user_id === (int) $user->id;
    }

    public function manage(User $user): bool
    {
        return $user->isAdmin();
    }
}
