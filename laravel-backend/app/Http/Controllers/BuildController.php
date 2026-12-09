<?php

namespace App\Http\Controllers;

use App\Models\BuildJob;
use App\Services\BuildControlService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BuildController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        return view('builds.index', ['jobs' => $user->buildJobs()->latest()->get()]);
    }

    public function store(BuildControlService $builds): RedirectResponse
    {
        $store = auth()->user()->stores()->firstOrFail();
        try {
            $builds->create(auth()->user(), $store);
            return back()->with('success', 'Build masuk antrean. APK generator belum dijalankan.');
        } catch (\Throwable $e) {
            return back()->withErrors($e->getMessage());
        }
    }

    public function show(BuildJob $buildJob): View
    {
        abort_unless($buildJob->user_id === auth()->id(), 404);
        return view('builds.show', ['job' => $buildJob]);
    }
}