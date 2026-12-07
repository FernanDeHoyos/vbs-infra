<?php

namespace App\Policies;

use App\Models\User;

class EditorAccountPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canManageEditors();
    }

    public function create(User $user): bool
    {
        return $user->canManageEditors();
    }

    public function update(User $user, User $editor): bool
    {
        return $user->canManageEditors() && ! $editor->is_cms_owner;
    }
}
