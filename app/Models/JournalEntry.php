<?php

namespace App\Models;

use App\Enums\Sensitivity;
use App\Models\User;
use App\Traits\FilterByBranch;
use App\Traits\HasUserstamps;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class JournalEntry extends Model implements HasMedia
{
    use InteractsWithMedia, FilterByBranch, HasUserstamps;

    protected $fillable = [
        'date',
        'party_id',
        'reference_no',
        'narration',
        'type',
        'debit',
        'credit',
        'sensitivity',
        'is_approved',
        'approved_by',
        'created_by',
        'updated_by',
        'branch_id',
        

    ];

    protected $casts = [
        'is_approved' => 'boolean',
    ];

    protected static function booted(): void
    {
        // An entry always lives in its party's branch
        static::saving(function (JournalEntry $journalEntry) {
            $journalEntry->branch_id = Party::withoutGlobalScopes()
                ->whereKey($journalEntry->party_id)
                ->value('branch_id');
        });
    }


    public function scopeVisibleTo($query, $user)
    {
        // Party sensitivity is disabled: every party of the branch is visible.
        // To enable it again, remove the next line and uncomment the block.
        return $query;

        // // Show all
        // if ($user->can('party_sensitivity.all')) {
        //     return $query;
        // }

        // $levels = [];

        // $levels[] = Sensitivity::LOW->value;

        // if ($user->can('party_sensitivity.high')) {
        //     $levels[] = Sensitivity::HIGH->value;
        // }

        // if ($user->can('party_sensitivity.medium')) {
        //     $levels[] = Sensitivity::MEDIUM->value;
        // }

        // return $query->whereHas('party', function ($query) use ($levels) {
        //     $query->whereIn('sensitivity', $levels);
        // });
    }



    protected function scopeDebitEntries(Builder $query): void
    {
        $query->where('type', 'debit');
    }

    protected function scopeCreditEntries(Builder $query): void
    {
        $query->where('type', 'credit');
    }

    protected function scopeApproved(Builder $query): void
    {
        $query->where('is_approved', true);
    }

    protected function scopeUnapproved(Builder $query): void
    {
        $query->where('is_approved', false);
    }

    public function party(): BelongsTo
    {
        return $this->belongsTo(Party::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class,'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class,'updated_by');
    }

    /**
     * Media conversions ('preview') are intentionally disabled.
     *
     * This app runs on shared hosting where `proc_open` is disabled at the
     * PHP level, which breaks Spatie Media Library's image optimizers
     * (Jpegoptim, Pngquant, etc.) that conversions depend on internally.
     * Even with `nonOptimized()` set, generation was unreliable on this host.
     *
     * Decision: skip conversions entirely and serve original files directly
     * via getFullUrl() in views, with CSS (width/height + object-fit) used
     * to constrain thumbnail display size instead of a real resized image.
     *
     * If this app ever moves to a VPS/cloud host with full proc_open/GD/Imagick
     * support, this method can be safely re-enabled to generate real thumbnails
     * again for better performance on large original images.
     */
    // public function registerMediaConversions(?Media $media = null): void
    // {
    //     $this->addMediaConversion('preview')
    //         ->width(300)
    //         ->height(300)
    //         ->nonOptimized()
    //         ->nonQueued();
    // }

}
