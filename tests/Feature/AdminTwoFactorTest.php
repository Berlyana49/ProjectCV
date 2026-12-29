<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\TwoFactorAuthenticator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminTwoFactorTest extends TestCase
{
    use RefreshDatabase;

    private const SECRET = 'GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ';

    public function test_admin_must_enroll_authenticator_before_first_admin_session(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'admin123',
            'role' => 'super_admin',
        ]);

        $this->post(route('login.post'), [
            'email' => $admin->email,
            'password' => 'admin123',
            'role' => 'super_admin',
        ])->assertRedirect(route('admin.two-factor.setup'));

        $this->assertGuest();

        $setup = $this->get(route('admin.two-factor.setup'))
            ->assertOk()
            ->assertViewIs('auth.admin-two-factor-setup');
        $secret = $setup->viewData('secret');
        $this->assertIsString($secret);
        $setup->assertSee($secret);

        $authenticator = app(TwoFactorAuthenticator::class);
        $code = $authenticator->codeAt($secret, now()->timestamp);

        $this->post(route('admin.two-factor.setup.confirm'), ['code' => 'wrong'])
            ->assertSessionHasErrors('code');

        $this->post(route('admin.two-factor.setup.confirm'), ['code' => $code])
            ->assertRedirect(route('admin.two-factor.recovery-codes'));

        $this->assertAuthenticatedAs($admin);
        $this->assertNotSame(
            $secret,
            DB::table('users')->where('id', $admin->getKey())->value('two_factor_secret')
        );
        $this->assertNotNull($admin->fresh()->two_factor_confirmed_at);

        $recoveryResponse = $this->get(route('admin.two-factor.recovery-codes'))
            ->assertOk()
            ->assertViewIs('auth.admin-two-factor-recovery-codes');
        $this->assertCount(10, $recoveryResponse->viewData('recoveryCodes'));

        $this->get(route('admin.two-factor.recovery-codes'))
            ->assertViewHas('recoveryCodes', []);
        $this->get(route('dashboard.super-admin'))->assertOk();
    }

    public function test_admin_login_requires_a_valid_unused_totp_code(): void
    {
        $admin = $this->createEnrolledAdmin();
        $authenticator = app(TwoFactorAuthenticator::class);
        $code = $authenticator->codeAt(self::SECRET, now()->timestamp);

        $this->post(route('login.post'), [
            'email' => $admin->email,
            'password' => 'password',
            'role' => 'super_admin',
            'two_factor_code' => 'invalid',
        ])->assertSessionHasErrors('two_factor_code');
        $this->assertGuest();

        $this->post(route('login.post'), [
            'email' => $admin->email,
            'password' => 'password',
            'role' => 'super_admin',
            'two_factor_code' => $code,
        ])->assertRedirect(route('dashboard.super-admin'));
        $this->assertAuthenticatedAs($admin);

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->post(route('login.post'), [
            'email' => $admin->email,
            'password' => 'password',
            'role' => 'super_admin',
            'two_factor_code' => $code,
        ])->assertSessionHasErrors('two_factor_code');
        $this->assertGuest();
    }

    public function test_recovery_code_can_only_be_used_once_to_login(): void
    {
        $authenticator = app(TwoFactorAuthenticator::class);
        $recoveryCode = $authenticator->generateRecoveryCodes(1)[0];
        $admin = $this->createEnrolledAdmin([$recoveryCode]);
        $credentials = [
            'email' => $admin->email,
            'password' => 'password',
            'role' => 'super_admin',
            'two_factor_code' => $recoveryCode,
        ];

        $this->post(route('login.post'), $credentials)
            ->assertRedirect(route('dashboard.super-admin'));
        $this->assertSame([], $admin->fresh()->two_factor_recovery_codes);

        $this->post(route('logout'));
        $this->post(route('login.post'), $credentials)
            ->assertSessionHasErrors('two_factor_code');
        $this->assertGuest();
    }

    public function test_admin_route_rejects_a_session_without_completed_two_factor_verification(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);

        $this->actingAs($admin)
            ->get(route('dashboard.super-admin'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    /**
     * @param  list<string>  $recoveryCodes
     */
    private function createEnrolledAdmin(array $recoveryCodes = []): User
    {
        $authenticator = app(TwoFactorAuthenticator::class);
        $admin = User::factory()->create(['role' => 'super_admin']);
        $hashedRecoveryCodes = [];

        foreach ($recoveryCodes as $recoveryCode) {
            $hash = $authenticator->hashRecoveryCode($recoveryCode);
            $hashedRecoveryCodes[] = $hash;
        }

        $admin->two_factor_secret = self::SECRET;
        $admin->two_factor_recovery_codes = $hashedRecoveryCodes;
        $admin->two_factor_confirmed_at = now();
        $admin->save();

        return $admin;
    }
}
