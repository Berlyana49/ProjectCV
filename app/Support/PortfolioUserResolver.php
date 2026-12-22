<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PortfolioUserResolver
{
    /**
     * Resolve the active user, falling back to a local demo user only in local env
     * while the authentication module is developed by another teammate.
     */
    public static function resolve(Request $request): User
    {
        if ($request->user() instanceof User) {
            return $request->user();
        }

        if (app()->environment('local')) {
            return User::query()->where('role', 'user')->first() ?? User::query()->create([
                'name' => 'Pengguna Demo',
                'email' => 'demo@portocv.local',
                'role' => 'user',
                'password' => Hash::make(Str::random(32)),
            ]);
        }

        abort(401, 'Silakan login terlebih dahulu untuk mengakses Master Portfolio.');
    }
}
