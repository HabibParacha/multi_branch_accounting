<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Marka extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'is_active',
    ];

    #Scope for Active
    public function scopeActive($query)
    {
        return $query->where('is_active',true);
    }

    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }
}
