<?php

namespace App\Jobs;

use App\Models\BuildJob;
use App\Services\EntitlementService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

/**
 * Phase 4 boundary: worker lifecycle exists; Android packaging remains explicit.
 * No quota is consumed unless a future worker produces a verified artifact.
 */
class BuildApkJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public int $buildJobId) {}

    public function handle(EntitlementService $entitlements): void
    {
        $job = BuildJob::findOrFail($this->buildJobId);
        $entitlements->markProcessing($job);

        $entitlements->markFailed(
            $job,
            'APK worker belum tersedia: Android SDK/Gradle dan template Capacitor belum terpasang.'
        );
    }
}