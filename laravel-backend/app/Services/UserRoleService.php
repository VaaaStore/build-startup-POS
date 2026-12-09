<?php

namespace App\Services;

use App\Models\User;

class UserRoleService
{
    public function resolve(User $user): string
    {
        $developerEmails = collect(config('services.developer_emails', []))
            ->map(fn ($email) => strtolower(trim((string) $email)))
            ->filter()
            ->values();

        if ($developerEmails->contains(strtolower((string) $user->email))) {
            return 'DEVELOPER';
        }

        $entitlement = $user->entitlement;
        if ($entitlement?->status === 'premium' &&
            (!$entitlement->starts_at || now()->greaterThanOrEqualTo($entitlement->starts_at)) &&
            (!$entitlement->expires_at || now()->lessThanOrEqualTo($entitlement->expires_at))) {
            return 'PREMIUM';
        }

        return 'USER';
    }
}