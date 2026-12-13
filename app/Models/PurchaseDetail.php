<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_id',
        'company',
        'lot_no',
        'garden_name',
        'purchased_qty',
        'wgt_per_unit',
        'expected_wgt',// purchased_qty * wgt_per_unit
        'shortage_wgt',
        'received_wgt',// expected_wgt - shortage_wgt
        
        'rate_basis',// per_wgt
        'rate',
        'amount',// received_wgt * rate * purchased_qty

        'sold_qty', 
        'balance_qty' // purchased_qty - balance_qty
    ];
    
    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }

}
