<?php

namespace App\Services;

use App\Models\BuildEntitlement;
use App\Models\BuildJob;
use App\Models\Store;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class EntitlementService
{
    public function reserve(User $user, Store $store, array $snapshot = [], string $templateVersion = '1.0.0', ?string $snapshotHash = null): BuildJob
    {
        return DB::transaction(function () use ($user, $store, $snapshot, $templateVersion, $snapshotHash): BuildJob {
            if ($store->user_id !== $user->id) {
                throw new RuntimeException('Toko bukan milik user.');
            }
            $role = $user->effectiveRole();
            $entitlement = BuildEntitlement::query()
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->first();

            if (!$entitlement && $role !== 'DEVELOPER') {
                throw new RuntimeException('Entitlement tidak ditemukan.');
            }

            if ($role !== 'DEVELOPER' && !$this->isActive($entitlement)) {
                throw new RuntimeException('Entitlement tidak aktif.');
            }

            if ($role !== 'DEVELOPER' && !$this->hasCapacity($entitlement, $role)) {
                throw new RuntimeException('Kuota build habis.');
            }

            $job = $store->buildJobs()->create([
                'user_id' => $user->id,
                'status' => 'queued',
                'config_snapshot' => $snapshot,
                'snapshot_hash' => $snapshotHash,
                'template_version' => $templateVersion,
            ]);

            if ($role !== 'DEVELOPER') {
                $this->incrementReserved($entitlement, $role);
            }

            return $job;
        });
    }

    public function markProcessing(BuildJob $job): BuildJob
    {
        return DB::transaction(function () use ($job): BuildJob {
            $lockedJob = BuildJob::query()->lockForUpdate()->findOrFail($job->id);
            if ($lockedJob->status !== 'queued') {
                throw new RuntimeException('Build bukan antrean aktif.');
            }
            $lockedJob->update(['status' => 'processing']);
            return $lockedJob->refresh();
        });
    }

    public function markCompleted(BuildJob $job): BuildJob
    {
        return DB::transaction(function () use ($job): BuildJob {
            $lockedJob = BuildJob::query()->lockForUpdate()->findOrFail($job->id);
            if (!in_array($lockedJob->status, ['queued', 'processing'], true)) {
                throw new RuntimeException('Build bukan reservasi aktif.');
            }
            $lockedJob->update(['status' => 'completed']);
            return $lockedJob->refresh();
        });
    }

    public function markFailed(BuildJob $job, ?string $error = null): BuildJob
    {
        return DB::transaction(function () use ($job, $error): BuildJob {
            $lockedJob = BuildJob::query()->lockForUpdate()->findOrFail($job->id);
            if (!in_array($lockedJob->status, ['queued', 'processing'], true)) {
                throw new RuntimeException('Build bukan reservasi aktif.');
            }

            $user = User::query()->findOrFail($lockedJob->user_id);
            $role = $user->effectiveRole();
            if ($role !== 'DEVELOPER') {
                $entitlement = BuildEntitlement::query()->where('user_id', $user->id)->lockForUpdate()->firstOrFail();
                $this->decrementReserved($entitlement, $role);
            }

            $lockedJob->update(['status' => 'failed', 'error_message' => $error]);
            return $lockedJob->refresh();
        });
    }

    public function isActive(BuildEntitlement $entitlement): bool
    {
        $now = now();
        return (!$entitlement->starts_at || $now->greaterThanOrEqualTo($entitlement->starts_at))
            && (!$entitlement->expires_at || $now->lessThanOrEqualTo($entitlement->expires_at));
    }

    private function hasCapacity(BuildEntitlement $entitlement, string $role): bool
    {
        if (!$this->isActive($entitlement)) return false;
        if ($role === 'USER') return $entitlement->lifetime_used < 1;
        if ($role === 'PREMIUM') return $entitlement->monthly_used < $entitlement->monthly_limit;
        return true;
    }

    private function incrementReserved(BuildEntitlement $entitlement, string $role): void
    {
        if ($role === 'USER') $entitlement->increment('lifetime_used');
        if ($role === 'PREMIUM') $entitlement->increment('monthly_used');
    }

    private function decrementReserved(BuildEntitlement $entitlement, string $role): void
    {
        if ($role === 'USER') $entitlement->decrement('lifetime_used');
        if ($role === 'PREMIUM') $entitlement->decrement('monthly_used');
    }
}

