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
        $now = now();
        if ($this->starts_at && $now->lessThan($this->starts_at)) return false;
        if ($this->expires_at && $now->greaterThan($this->expires_at)) return false;
        if ($this->status === 'developer') return true;
        if ($this->status === 'free') return $this->lifetime_used < 1;
        return $this->status === 'premium' && $this->monthly_used < $this->monthly_limit;
    }
}
