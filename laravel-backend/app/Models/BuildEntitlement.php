<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BuildEntitlement extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'status',
        'starts_at',
        'expires_at',
        'monthly_limit',
        'monthly_used',
        'lifetime_used',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function canBuild(): bool
    {
        if ($this->status === 'developer') {
            return true;
        }

        if ($this->status === 'free') {
            return $this->lifetime_used < 1;
        }

        if ($this->status === 'premium') {
            if ($this->expires_at && now()->greaterThan($this->expires_at)) {
                return false;
            }
            return $this->monthly_used < $this->monthly_limit;
        }

        return false;
    }
}
