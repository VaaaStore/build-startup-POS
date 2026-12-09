<?php

namespace App\Services;

use App\Models\BuildJob;
use App\Models\Store;
use App\Models\User;
use RuntimeException;

class BuildControlService
{
    public function __construct(private EntitlementService $entitlements, private ConfigSnapshotService $snapshots) {}

    public function create(User $user, Store $store, string $templateVersion = '1.0.0'): BuildJob
    {
        if ($store->user_id !== $user->id) throw new RuntimeException('Toko bukan milik user.');
        $snapshot = $this->snapshots->make($store);
        $canonical = json_encode($snapshot, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        return $this->entitlements->reserve($user, $store, $snapshot, $templateVersion, hash('sha256', $canonical));
    }
}