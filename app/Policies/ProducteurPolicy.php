<?php

namespace App\Policies;

use App\Models\Producteur;
use App\Models\User;

class ProducteurPolicy extends AdminPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, $record): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, $record): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, $record): bool
    {
        return $user->isAdmin();
    }
}
