<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\UserRole;
use App\Models\Branch;
use App\Traits\FilterByBranch;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_active',
        'branch_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Scope a query to exclude super admin users.
     */
    public function scopeWithoutSuperAdmin(Builder $query): void
    {
        $query->whereDoesntHave('roles', fn ($query) => $query->where('name', UserRole::SUPER_ADMIN->value));
    }

    #Scope for Active
    public function scopeActive($query)
    {
        return $query->where('is_active',true);
    }

    #Scope for users of the branch currently being worked in
    public function scopeOfCurrentBranch($query)
    {
        $branchId = auth()->user()?->currentBranchId();

        return $query->when($branchId, fn ($query) => $query->where('branch_id', $branchId));
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole(UserRole::SUPER_ADMIN);
    }

    /**
     * Branch the user is working in right now.
     * Super admin -> branch picked in the header switcher (null = All Branches).
     * Everyone else -> their own branch.
     */
    public function currentBranchId(): ?int
    {
        if ($this->isSuperAdmin()) {
            return session('current_branch_id');
        }

        return $this->branch_id;
    }

    public function currentBranch(): ?Branch
    {
        return $this->currentBranchId()
            ? Branch::find($this->currentBranchId())
            : null;
    }

    /**
     * Super admin viewing the consolidated "All Branches" data.
     */
    public function isAllBranchesMode(): bool
    {
        return $this->isSuperAdmin() && ! $this->currentBranchId();
    }

    /**
     * Branch name for headers and printed reports.
     */
    public function currentBranchName(): string
    {
        return $this->currentBranch()?->name ?? 'All Branches';
    }

}
