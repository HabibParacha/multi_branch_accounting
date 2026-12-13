<?php

namespace App\Traits;

use App\Models\Branch;
use App\Models\Scopes\BranchScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait FilterByBranch
{
    /**
     * Laravel automatically runs boot[TraitName] when the model boots.
     * The branch is resolved inside the closures on every query/insert,
     * never at boot time (boot runs only once per PHP process).
     */
    protected static function bootFilterByBranch(): void
    {
        static::addGlobalScope(new BranchScope);

        static::creating(function (Model $model) {
            $user = auth()->user();

            // Console / seeders: caller must set branch_id itself
            if (! $user) {
                return;
            }

            $model->branch_id ??= $user->currentBranchId();

            if (! $model->branch_id) {
                throw new \RuntimeException('Select a branch before creating ' . class_basename($model) . '.');
            }
        });
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }
}
