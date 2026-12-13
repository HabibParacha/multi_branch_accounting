<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Branch admins manage only users of their own branch, never super admins.
     * Super admin passes every check through Gate::before.
     */
    private function canManage(User $authUser, User $user): bool
    {
        return ! $user->isSuperAdmin()
            && (int) $user->branch_id === (int) $authUser->branch_id;
    }

    public function update(User $authUser, User $user): bool
    {
        return $this->canManage($authUser, $user);
    }

    public function delete(User $authUser, User $user): bool
    {
        return $this->canManage($authUser, $user);
    }
}
