<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class BranchScope implements Scope
{
    /**
     * Limit rows to the branch the user is currently working in.
     */
    public function apply(Builder $builder, Model $model): void
    {
        $user = auth()->user();

        // Console, seeders and signed links (party-ledger download) run without a user
        if (! $user) {
            return;
        }

        // Super admin in "All Branches" mode
        if ($user->isSuperAdmin() && ! $user->currentBranchId()) {
            return;
        }

        // Fail closed: a branch user without a branch sees nothing
        if (! $user->currentBranchId()) {
            $builder->whereRaw('1 = 0');
            return;
        }

        $builder->where($model->qualifyColumn('branch_id'), $user->currentBranchId());
    }
}
