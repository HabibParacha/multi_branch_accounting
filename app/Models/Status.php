<?php

namespace App\Models;
use App\Enums\StatusType;
use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    protected $fillable = [
        'type',
        'name',
        'slug',
        'color',
        'sort_order',
        'is_active',
    ];

    public function scopeTypePurchase($query)
    {
        return $query->where('type', StatusType::PURCHASE);
    }
    public function scopeTypeInvoice($query)
    {
        return $query->where('type', StatusType::INVOICE);
    }
}
