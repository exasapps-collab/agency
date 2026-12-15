<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'branch_id',
        'name',
        'email',
        'password',
        'phone',
        'user_type',
        'is_active',
        'last_login_at',
        'last_login_ip',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected ?array $cachedPermissionNames = null;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_user')->withPivot('branch_id', 'created_at');
    }

    public function candidate(): HasOne
    {
        return $this->hasOne(Candidate::class);
    }

    public function isStaff(): bool
    {
        return $this->user_type === 'staff';
    }

    public function isCandidate(): bool
    {
        return $this->user_type === 'candidate';
    }

    public function hasRole(string|array $roleNames): bool
    {
        $names = is_array($roleNames) ? $roleNames : [$roleNames];

        if ($this->relationLoaded('roles')) {
            return $this->roles->whereIn('name', $names)->isNotEmpty();
        }

        return $this->roles()->whereIn('name', $names)->exists();
    }

    public function hasGlobalAccess(): bool
    {
        if ($this->relationLoaded('roles')) {
            return $this->roles->contains('scope', 'global');
        }

        return $this->roles()->where('scope', 'global')->exists();
    }

    public function hasPermission(string $permissionName): bool
    {
        if ($this->hasRole('super_admin')) {
            return true;
        }

        if ($this->cachedPermissionNames === null) {
            $this->cachedPermissionNames = Permission::query()
                ->whereHas('roles.users', fn ($q) => $q->where('users.id', $this->id))
                ->pluck('name')
                ->all();
        }

        return in_array($permissionName, $this->cachedPermissionNames, true);
    }

    public function clearPermissionCache(): void
    {
        $this->cachedPermissionNames = null;
    }
}
