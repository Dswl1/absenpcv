<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create([
            'email' => 'admin@pcv.com',
            'password' => Hash::make('password123'),
        ]);
    }

    public function test_admin_can_login_with_valid_credentials(): void
    {
        $admin = $this->admin();

        $this->post('/login', [
            'email' => 'admin@pcv.com',
            'password' => 'password123',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($admin);
    }

    public function test_login_fails_with_invalid_password(): void
    {
        $this->admin();

        $this->from('/login')->post('/login', [
            'email' => 'admin@pcv.com',
            'password' => 'salah',
        ])->assertRedirect('/login')->assertSessionHasErrors([
            'email' => 'Email atau password salah.',
        ]);

        $this->assertGuest();
    }

    public function test_login_is_throttled_after_five_failed_attempts(): void
    {
        $this->admin();

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->from('/login')->post('/login', [
                'email' => 'admin@pcv.com',
                'password' => 'salah',
            ])->assertRedirect('/login')->assertSessionHasErrors('email');
        }

        $this->from('/login')->post('/login', [
            'email' => 'admin@pcv.com',
            'password' => 'password123',
        ])->assertRedirect('/login')->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_authenticated_user_is_redirected_from_login(): void
    {
        $this->actingAs($this->admin())
            ->get('/login')
            ->assertRedirect('/dashboard');
    }

    public function test_admin_can_logout(): void
    {
        $this->actingAs($this->admin())
            ->post('/logout')
            ->assertRedirect('/login');

        $this->assertGuest();
    }
}
