<?php

namespace App\Policies;

use App\Models\Grant;
use App\Models\User;

class GrantPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function view(User $user, Grant $grant): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function update(User $user, Grant $grant): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function delete(User $user, Grant $grant): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }
}
