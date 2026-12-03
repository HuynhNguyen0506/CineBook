<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class AuthSeparationTest extends TestCase
{
    public function test_user_can_log_in_through_user_login(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->post(route('submitLogin'), [
            'login' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_cannot_log_in_through_user_login(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->post(route('submitLogin'), [
            'login' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('login'))
            ->assertSessionHas('error');

        $this->assertGuest();
    }

    public function test_admin_can_log_in_through_admin_login(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->post(route('admin.submit'), [
            'login' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_user_cannot_log_in_through_admin_login(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->post(route('admin.submit'), [
            'login' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.login'))
            ->assertSessionHas('error');

        $this->assertGuest();
    }

    public function test_user_can_log_out_through_user_logout_route(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_admin_cannot_use_user_logout_route(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('logout'))
            ->assertForbidden();

        $this->assertAuthenticatedAs($admin);
    }

    public function test_user_cannot_use_admin_logout_route(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->post(route('admin.logout'))
            ->assertForbidden();

        $this->assertAuthenticatedAs($user);
    }
}
