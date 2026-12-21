<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_page_is_available(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Buat akun PortoCV');
    }

    public function test_registered_user_can_register_and_is_logged_in(): void
    {
        $this->post(route('register.post'), [
            'name' => 'Registered User',
            'email' => 'registered@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
            ->assertRedirect(route('dashboard.user'));

        $user = User::where('email', 'registered@example.com')->firstOrFail();

        $this->assertSame('user', $user->role);
        $this->assertTrue(Hash::check('password123', $user->password));
        $this->assertAuthenticatedAs($user);
    }

    public function test_registration_rejects_duplicate_email(): void
    {
        User::factory()->create([
            'email' => 'registered@example.com',
        ]);

        $this->from(route('register'))
            ->post(route('register.post'), [
                'name' => 'Registered User',
                'email' => 'registered@example.com',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors('email');
    }

    public function test_registration_requires_matching_password_confirmation(): void
    {
        $this->from(route('register'))
            ->post(route('register.post'), [
                'name' => 'Registered User',
                'email' => 'registered@example.com',
                'password' => 'password123',
                'password_confirmation' => 'password456',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors('password');

        $this->assertGuest();
    }
}
