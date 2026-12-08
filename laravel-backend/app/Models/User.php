<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Services\UserRoleService;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'google_sub',
        'avatar',
        'role',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isDeveloper(): bool
    {
        return app(UserRoleService::class)->resolve($this) === 'DEVELOPER';
    }

    public function effectiveRole(): string
    {
        return app(UserRoleService::class)->resolve($this);
    }

    public function isPremium(): bool
    {
        return $this->effectiveRole() === 'PREMIUM';
    }

    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }

    public function stores(): HasMany
    {
        return $this->hasMany(Store::class);
    }

    public function entitlement(): HasOne
    {
        return $this->hasOne(BuildEntitlement::class);
    }

    public function buildJobs(): HasMany
    {
        return $this->hasMany(BuildJob::class);
    }
}

