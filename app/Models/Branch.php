<?php

namespace App\Models;

use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::addGlobalScope('currentBranch', function (Builder $builder) {
            if (auth()->check() && !auth()->user()->hasRole('super-admin')) {
                $builder->where('id', auth()->user()->branch_id);
            }
        });
    }

    protected $fillable = [
        'name',
        'is_active'
    ];

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', 1);
    }

}
