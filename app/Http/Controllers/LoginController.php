<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\TwoFactorAuthenticator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LoginController extends Controller
{
    public function store(Request $request, TwoFactorAuthenticator $authenticator): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'role' => ['required', 'in:super_admin,user'],
            'two_factor_code' => ['nullable', 'string', 'max:64'],
        ]);

        $passwordCredentials = [
            'email' => $credentials['email'],
            'password' => $credentials['password'],
        ];

        if (! Auth::validate($passwordCredentials)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau password tidak sesuai.']);
        }

        $user = User::query()->where('email', $credentials['email'])->first();

        if ($user === null || (string) $user->role !== $credentials['role']) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Akun ini tidak memiliki role yang dipilih.']);
        }

        if ($credentials['role'] === 'super_admin') {
            if ($user->two_factor_secret === null || $user->two_factor_confirmed_at === null) {
                $request->session()->regenerate();
                $request->session()->put([
                    'pending_admin_two_factor_user_id' => $user->getKey(),
                    'pending_admin_two_factor_expires_at' => now()->addMinutes(10)->timestamp,
                ]);

                return redirect()->route('admin.two-factor.setup');
            }

            $code = (string) ($credentials['two_factor_code'] ?? '');

            if (! $this->verifyAdminCode($user, $code, $authenticator)) {
                return back()
                    ->withInput($request->only('email'))
                    ->withErrors(['two_factor_code' => 'Kode Authenticator atau kode pemulihan tidak valid.']);
            }

            Auth::login($user);
            $request->session()->regenerate();
            $request->session()->put('admin_two_factor_verified_user_id', $user->getKey());
        } else {
            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();
        }

        return redirect()->intended(match ($credentials['role']) {
            'super_admin' => route('dashboard.super-admin'),
            'user' => route('dashboard.user'),
        });
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function verifyAdminCode(User $admin, string $code, TwoFactorAuthenticator $authenticator): bool
    {
        return DB::transaction(function () use ($admin, $code, $authenticator): bool {
            $lockedAdmin = User::query()->lockForUpdate()->find($admin->getKey());

            if ($lockedAdmin === null
                || $lockedAdmin->two_factor_secret === null
                || $lockedAdmin->two_factor_confirmed_at === null) {
                return false;
            }

            $counter = $authenticator->matchingCounter($lockedAdmin->two_factor_secret, $code);

            if ($counter !== null) {
                $lastUsedCounter = $lockedAdmin->two_factor_last_used_counter;

                if ($lastUsedCounter !== null && $counter <= $lastUsedCounter) {
                    return false;
                }

                $lockedAdmin->two_factor_last_used_counter = $counter;
                $lockedAdmin->save();

                return true;
            }

            $remainingCodes = $authenticator->consumeRecoveryCode(
                $lockedAdmin->two_factor_recovery_codes ?? [],
                $code
            );

            if ($remainingCodes === null) {
                return false;
            }

            $lockedAdmin->two_factor_recovery_codes = $remainingCodes;
            $lockedAdmin->save();

            return true;
        });
    }
}
