<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\Concerns\CreatesRecords;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use CreatesRecords, RefreshDatabase;

    public function test_user_can_login_and_reach_dashboard(): void
    {
        $user = User::factory()->create(['password' => Hash::make('secret123')]);

        $response = $this->post('/login', ['email' => $user->email, 'password' => 'secret123']);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $user = User::factory()->create(['password' => Hash::make('secret123')]);

        $response = $this->from('/login')->post('/login', ['email' => $user->email, 'password' => 'nope']);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_inactive_user_cannot_login(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('secret123'),
            'is_active' => false,
        ]);

        $response = $this->from('/login')->post('/login', ['email' => $user->email, 'password' => 'secret123']);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_is_redirected_to_admin_dashboard(): void
    {
        $admin = $this->admin(['password' => Hash::make('secret123')]);

        $response = $this->post('/login', ['email' => $admin->email, 'password' => 'secret123']);

        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_inactive_admin_is_logged_out_of_the_admin_panel(): void
    {
        $admin = $this->admin(['is_active' => false]);

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }
}
