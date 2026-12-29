<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_available(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk ke PortoCV');
    }

    public function test_super_admin_with_no_two_factor_setup_is_redirected_to_enrollment(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123'),
            'role' => 'super_admin',
        ]);

        $this->post(route('login.post'), [
            'email' => $admin->email,
            'password' => 'admin123',
            'role' => 'super_admin',
        ])
            ->assertRedirect(route('admin.two-factor.setup'));

        $this->assertGuest();
        $this->get(route('admin.two-factor.setup'))
            ->assertOk()
            ->assertSee('Hubungkan aplikasi Authenticator');
    }

    public function test_registered_user_can_login(): void
    {
        $user = User::factory()->create([
            'email' => 'user@example.com',
            'password' => Hash::make('user123'),
            'role' => 'user',
        ]);

        $this->post(route('login.post'), [
            'email' => $user->email,
            'password' => 'user123',
            'role' => 'user',
        ])
            ->assertRedirect(route('dashboard.user'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_rejects_wrong_role(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123'),
            'role' => 'super_admin',
        ]);

        $this->from(route('login'))
            ->post(route('login.post'), [
                'email' => $admin->email,
                'password' => 'admin123',
                'role' => 'user',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
