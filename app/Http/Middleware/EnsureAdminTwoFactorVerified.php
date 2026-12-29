<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminTwoFactorVerified
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $verifiedUserId = $request->session()->get('admin_two_factor_verified_user_id');

        if ($user === null
            || $user->two_factor_confirmed_at === null
            || $user->two_factor_secret === null
            || (string) $verifiedUserId !== (string) $user->getKey()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['email' => 'Verifikasi dua langkah diperlukan. Silakan masuk kembali.']);
        }

        return $next($request);
    }
}
