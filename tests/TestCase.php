<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function actingAsSuperAdmin(User $admin): static
    {
        if ($admin->two_factor_confirmed_at === null) {
            $admin->two_factor_secret = 'GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ';
            $admin->two_factor_recovery_codes = [];
            $admin->two_factor_confirmed_at = now();
            $admin->save();
        }

        $this->actingAs($admin);
        $this->withSession([
            'admin_two_factor_verified_user_id' => $admin->getKey(),
        ]);

        return $this;
    }
}
