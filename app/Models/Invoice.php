<?php

namespace App\Models;

use App\Enums\Sensitivity;
use App\Models\InvoiceDetail;
use App\Models\Party;
use App\Models\Status;
use App\Traits\FilterByBranch;
use App\Traits\HasUserstamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasUserstamps, HasFactory;

    protected $fillable = [
        'invoice_date',
        'due_date',
        'due_days',
        'party_id',
        'broker_name',
        'delivery_point',
        'total_qty',
        'brokerage',
        'cartage',
        'weighing_charges',
        'plus_description',
        'plus_amount',
        'minus_description',
        'minus_amount',
        'status_id',
        'remarks',
        'total_amount',
        'created_by',
        'updated_by',
        'branch_id',
    ];

    public function scopeVisibleTo($query, $user)
    {
        // Show all
        if ($user->can('party_sensitivity.all')) {
            return $query;
        }

        $levels = [];

        $levels[] = Sensitivity::LOW->value;

        if ($user->can('party_sensitivity.high')) {
            $levels[] = Sensitivity::HIGH->value;
        }

        if ($user->can('party_sensitivity.medium')) {
            $levels[] = Sensitivity::MEDIUM->value;
        }

        return $query->whereHas('party', function ($query) use ($levels) {
            $query->whereIn('sensitivity', $levels);
        });
    }

    public function getDueDateAttribute($value)
    {
        if ($this->due_days && $this->invoice_date) {
            return date('Y-m-d', strtotime($this->invoice_date . ' + ' . $this->due_days . ' days'));
        }
        return $this->attributes['due_date'];
    }
    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    public function details()
    {
        return $this->hasMany(InvoiceDetail::class);
    }

    public function party()
    {
        return $this->belongsTo(Party::class);
    }

    public function syncTotals()
    {
        $this->total_qty = $this->details()->sum('sold_qty');
        $this->total_amount = $this->details()->sum('amount');
        $this->save();
    }
}
