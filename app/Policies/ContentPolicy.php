<?php

namespace App\Policies;

use App\Models\ProjectCategory;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class ContentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canEditContent();
    }

    public function view(User $user): bool
    {
        return $user->canEditContent();
    }

    public function create(User $user): bool
    {
        return $user->canEditContent();
    }

    public function update(User $user): bool
    {
        return $user->canEditContent();
    }

    public function delete(User $user, Model $record): bool
    {
        return $user->canEditContent()
            && (! $record instanceof ProjectCategory || ! $record->projects()->exists());
    }

    public function reorder(User $user): bool
    {
        return $user->canEditContent();
    }
}
