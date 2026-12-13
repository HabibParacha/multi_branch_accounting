<?php

namespace App\Models;

use App\Models\Marka;
use App\Models\Status;
use App\Models\PurchaseDetail;
use Spatie\Image\Enums\Fit;
use App\Traits\FilterByBranch;
use App\Traits\HasUserstamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Purchase extends Model implements HasMedia
{
    use HasUserstamps, InteractsWithMedia, HasFactory;
    
    protected $fillable = [
        'marka_id',
        'purchase_date',
        'consignee_name',
        'bill_no',
        'invoice_no',
        'vessel',
        'warehouse',
        'status_id',
        'remarks',

        'total_purchased_qty',
        'total_sold_qty',
        'total_balance_qty',

        'total_amount',

        'created_by',
        'updated_by',
        'branch_id',
    ];

    public function marka()
    {
        return $this->belongsTo(Marka::class);
    }
    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    public function details()
    {
        return $this->hasMany(PurchaseDetail::class);
    }

    public function timelines()
    {
        return $this->hasMany(PurchaseTimeline::class);
    }

    // public function registerMediaConversions(?Media $media = null): void
    // {
    //     $this
    //         ->addMediaConversion('preview')
    //         ->fit(Fit::Contain, 300, 300)
    //         ->nonQueued();
    // }

    public function syncTotal(): void
    {
        $this->total_purchased_qty = $this->details()->sum('purchased_qty');
        $this->total_sold_qty = $this->details()->sum('sold_qty');
        $this->total_balance_qty = $this->details()->sum('balance_qty');
        $this->total_amount = $this->details()->sum('amount');

        $this->save();
    }
}
