<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\TwoFactorAuthenticator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminTwoFactorController extends Controller
{
    public function showSetup(Request $request, TwoFactorAuthenticator $authenticator): View|RedirectResponse
    {
        $admin = $this->pendingAdmin($request);

        if ($admin === null) {
            return $this->expiredSetupRedirect($request);
        }

        if ($admin->two_factor_confirmed_at !== null && $admin->two_factor_secret !== null) {
            return redirect()->route('login');
        }

        $secret = $request->session()->get('pending_admin_two_factor_secret');

        if (! is_string($secret) || $secret === '') {
            $secret = $authenticator->generateSecret();
            $request->session()->put('pending_admin_two_factor_secret', $secret);
        }

        return view('auth.admin-two-factor-setup', [
            'secret' => $secret,
        ]);
    }

    public function confirmSetup(Request $request, TwoFactorAuthenticator $authenticator): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'regex:/^\d{6}$/D'],
        ]);

        $admin = $this->pendingAdmin($request);
        $secret = $request->session()->get('pending_admin_two_factor_secret');

        if ($admin === null || ! is_string($secret) || $secret === '') {
            return $this->expiredSetupRedirect($request);
        }

        $counter = $authenticator->matchingCounter($secret, $validated['code']);

        if ($counter === null) {
            return back()->withErrors([
                'code' => 'Kode tidak cocok. Periksa waktu perangkat Authenticator dan coba lagi.',
            ]);
        }

        $recoveryCodes = $authenticator->generateRecoveryCodes();
        $hashedRecoveryCodes = array_map(
            fn (string $code): string => $authenticator->hashRecoveryCode($code),
            $recoveryCodes
        );

        $admin = DB::transaction(function () use ($admin, $secret, $counter, $hashedRecoveryCodes): ?User {
            $lockedAdmin = User::query()->lockForUpdate()->find($admin->getKey());

            if ($lockedAdmin === null || $lockedAdmin->two_factor_confirmed_at !== null) {
                return null;
            }

            $lockedAdmin->two_factor_secret = $secret;
            $lockedAdmin->two_factor_recovery_codes = $hashedRecoveryCodes;
            $lockedAdmin->two_factor_confirmed_at = now();
            $lockedAdmin->two_factor_last_used_counter = $counter;
            $lockedAdmin->save();

            return $lockedAdmin;
        });

        if ($admin === null) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Pengaturan 2FA sudah berubah. Silakan masuk kembali.']);
        }

        Auth::login($admin);
        $request->session()->regenerate();
        $request->session()->forget([
            'pending_admin_two_factor_user_id',
            'pending_admin_two_factor_expires_at',
            'pending_admin_two_factor_secret',
        ]);
        $request->session()->put('admin_two_factor_verified_user_id', $admin->getKey());
        $request->session()->flash('admin_two_factor_recovery_codes', $recoveryCodes);

        return redirect()->route('admin.two-factor.recovery-codes');
    }

    public function showRecoveryCodes(Request $request): View
    {
        $recoveryCodes = $request->session()->pull('admin_two_factor_recovery_codes', []);

        return view('auth.admin-two-factor-recovery-codes', [
            'recoveryCodes' => $recoveryCodes,
        ]);
    }

    private function pendingAdmin(Request $request): ?User
    {
        $adminId = $request->session()->get('pending_admin_two_factor_user_id');
        $expiresAt = $request->session()->get('pending_admin_two_factor_expires_at');

        if (! is_numeric($adminId) || ! is_numeric($expiresAt) || (int) $expiresAt < now()->timestamp) {
            return null;
        }

        return User::query()
            ->whereKey($adminId)
            ->where('role', 'super_admin')
            ->first();
    }

    private function expiredSetupRedirect(Request $request): RedirectResponse
    {
        $request->session()->forget([
            'pending_admin_two_factor_user_id',
            'pending_admin_two_factor_expires_at',
            'pending_admin_two_factor_secret',
        ]);

        return redirect()->route('login')
            ->withErrors(['email' => 'Sesi pengaturan 2FA berakhir. Silakan masuk kembali.']);
    }
}
