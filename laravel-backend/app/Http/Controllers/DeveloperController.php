<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\BuildEntitlement;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DeveloperController extends Controller
{
    public function activateByEmail(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => ['required', 'email', 'max:255']]);
        $user = User::query()->whereRaw('LOWER(email) = ?', [strtolower(trim($data['email']))])->first();
        if (!$user) return back()->withInput()->withErrors(['email' => 'User belum login atau email Google tidak ditemukan.']);
        if ($user->effectiveRole() === 'DEVELOPER') return back()->withErrors(['email' => 'Akun developer tidak dapat diubah.']);
        $entitlement = BuildEntitlement::firstOrCreate(['user_id' => $user->id], ['status' => 'free', 'monthly_limit' => 1, 'monthly_used' => 0, 'lifetime_used' => 0]);
        $before = $entitlement->only(['status', 'starts_at', 'expires_at', 'monthly_limit', 'monthly_used']);
        $start = now(); $end = $start->copy()->addDays(30);
        $entitlement->update(['status' => 'premium', 'starts_at' => $start, 'expires_at' => $end, 'monthly_limit' => 20, 'monthly_used' => 0]);
        AuditLog::create(['user_id' => auth()->id(), 'action' => 'entitlement.activate_by_email', 'details' => ['target_user_id' => $user->id, 'target_email' => $user->email, 'before' => $before, 'after' => $entitlement->fresh()->only(['status', 'starts_at', 'expires_at', 'monthly_limit', 'monthly_used'])], 'ip_address' => $request->ip()]);
        return back()->with('success', "Premium aktif untuk {$user->email}: 20 build sampai {$end->format('d/m/Y')}.");
    }

    public function index(Request $request): View
    {
        $query = User::query()->with('entitlement')->withCount('buildJobs')->orderBy('email');
        if ($email = trim((string) $request->query('email'))) $query->where('email', 'like', '%'.$email.'%');
        return view('developer.index', ['users' => $query->paginate(25)->withQueryString()]);
    }

    public function updatePremium(Request $request, User $user): RedirectResponse
    {
        abort_if($user->effectiveRole() === 'DEVELOPER', 403, 'Akun developer tidak dapat diubah.');
        $data = $request->validate([
            'action' => ['required', 'in:activate,renew,deactivate'],
            'starts_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ]);
        $entitlement = BuildEntitlement::firstOrCreate(['user_id' => $user->id], ['status' => 'free', 'monthly_limit' => 1, 'monthly_used' => 0, 'lifetime_used' => 0]);
        $before = $entitlement->only(['status', 'starts_at', 'expires_at', 'monthly_limit', 'monthly_used']);
        if ($data['action'] === 'deactivate') {
            $entitlement->update(['status' => 'free', 'starts_at' => null, 'expires_at' => null, 'monthly_limit' => 1, 'monthly_used' => 0]);
        } else {
            $start = isset($data['starts_at']) ? now()->parse($data['starts_at']) : now();
            $end = isset($data['expires_at']) ? now()->parse($data['expires_at']) : $start->copy()->addDays(30);
            if ($data['action'] === 'renew' && !$request->filled('starts_at')) $start = now();
            $entitlement->update(['status' => 'premium', 'starts_at' => $start, 'expires_at' => $end, 'monthly_limit' => 20, 'monthly_used' => 0]);
        }
        AuditLog::create(['user_id' => auth()->id(), 'action' => 'entitlement.'. $data['action'], 'details' => ['target_user_id' => $user->id, 'before' => $before, 'after' => $entitlement->fresh()->only(['status', 'starts_at', 'expires_at', 'monthly_limit', 'monthly_used'])], 'ip_address' => $request->ip()]);
        return back()->with('success', 'Entitlement diperbarui.');
    }
}