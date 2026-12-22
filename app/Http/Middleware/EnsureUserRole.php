<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    /**
     * Handle an incoming request and enforce strict role separation.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if ($user === null) {
            if ($request->expectsJson()) {
                abort(401, 'Silakan login terlebih dahulu.');
            }

            return redirect()->route('login');
        }

        $userRole = (string) ($user->role ?: 'user');

        if (! in_array($userRole, $roles, true)) {
            if ($request->expectsJson()) {
                abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
            }

            $targetRoute = $userRole === 'super_admin'
                ? route('dashboard.super-admin')
                : route('dashboard.user');

            return redirect($targetRoute)->with(
                'status',
                'Akses dialihkan karena halaman tersebut khusus untuk role berbeda.'
            );
        }

        return $next($request);
    }
}
