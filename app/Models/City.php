<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Database\Eloquent\Builder;

class City extends Model
{
    protected $fillable = [
        'name',
        'is_active'
    ];

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', 1);
    }

    public function parties()
    {
        return $this->hasMany(Party::class);
    }
}
