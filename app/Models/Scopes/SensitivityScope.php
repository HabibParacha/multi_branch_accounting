<?php

namespace App\Models\Scopes;

use App\Enums\Sensitivity;
use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class SensitivityScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        $user = auth()->user();
        
        if($user->hasRole(UserRole::SUPER_ADMIN))
        {
            return; // no restriction
        }

        if($user->hasRole(UserRole::ACCOUNTANT))
        {
            $builder->whereIn('sensitivity', [
                Sensitivity::MEDIUM, 
                Sensitivity::LOW
            ]);

            return;
        }

        $builder->where('sensitivity',Sensitivity::LOW)
            ->where('created_by', $user->id);

        
    }
}
