<?php

namespace App\Models;

use App\Enums\Sensitivity;
use App\Models\JournalEntry;
use App\Traits\FilterByBranch;
use App\Traits\HasUserstamps;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Party extends Model
{
    use HasFactory,HasUserstamps, FilterByBranch;
    
    protected $fillable = [
        'code',
        'type',
        'first_name',
        'last_name',
        'full_name',
        'company_name',

        'phone',
        'whatsapp',
        'email',

        'address',
        'city_id',
        'country',
                
        'credit_limit',
        'opening_balance',
        'opening_balance_type',
        
        'notes',

        'is_active',
        'sensitivity',
        'created_by',
        'updated_by',
        'branch_id',
        'opening_journal_entry_id'
    ];

    protected function firstName(): Attribute
    { return Attribute::make(set: fn (?string $value) => $value ? ucwords(strtolower($value)) : null, ); }

    protected function lastName(): Attribute
    {   return Attribute::make(set: fn (?string $value) => $value ? ucwords(strtolower($value)) : null, ); }

    protected function fullName(): Attribute
    {   return Attribute::make(set: fn (?string $value) => $value ? ucwords(strtolower($value)) : null, ); }

    protected function companyName(): Attribute
    {   return Attribute::make(set: fn (?string $value) => $value ? ucwords(strtolower($value)) : null, ); }

    protected function country(): Attribute
    {   return Attribute::make(set: fn (?string $value) => $value ? ucwords(strtolower($value)) : null, ); }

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

        // return $query->whereIn('sensitivity', $levels);
        
    }

    
    #Scope for customers
    public function scopeCustomers($query)
    {
        return $query->wherein('type', ['customer','both']);
    }

    #Scope for suppliers
    public function scopeSuppliers($query)
    {
        return $query->wherein('type', ['supplier','both']);
    }
    #Scope for Active
    public function scopeActive($query)
    {
        return $query->where('is_active',true);
    }





    // Party codes are unique company-wide, so this intentionally
    // looks at all branches (DB::table bypasses the branch scope)
    public static function getFirstAvailablePartyCode()
    {
        $codes = DB::table('parties')->orderBy('code')->pluck('code');
        for ($i = 1; $i <= $codes->count() + 1; $i++) {
            if (!$codes->contains($i)){
                return $i;
            } 
        }
    }

   
    public function ledgers()
    {
        return $this->hasMany(JournalEntry::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    
}
