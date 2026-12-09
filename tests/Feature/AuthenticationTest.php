<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_and_authenticates_a_user_with_user_role(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Nusa User',
            'email' => 'nusa@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'nusa@example.com',
            'role' => 'user',
        ]);
    }

    public function test_non_admin_user_is_redirected_from_admin_panel(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get('/admin')
            ->assertRedirect('/')
            ->assertSessionHas('error');
    }

    public function test_login_and_registration_pages_and_home_payment_timer_render(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Daftar di sini')
            ->assertSee('Login')
            ->assertDontSee('Logout');

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Konfirmasi Password');

        $this->get('/')
            ->assertOk()
            ->assertSee('Sisa waktu bayar: 15:00')
            ->assertSee('setInterval(updateCountdown,1000)', false)
            ->assertDontSee('id="admin"', false)
            ->assertDontSee('id="nav-admin"', false);
    }

    public function test_user_can_login_with_remember_and_logout(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('password123'),
        ]);

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password123',
            'remember' => 'on',
        ])->assertRedirect('/');

        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_admin_navigation_is_only_shown_to_admins(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $this->actingAs($user)
            ->get(route('login'))
            ->assertSee('Logout')
            ->assertDontSee('>Admin</a>', false);

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)
            ->get(route('login'))
            ->assertSee('>Admin</a>', false);
    }
}
