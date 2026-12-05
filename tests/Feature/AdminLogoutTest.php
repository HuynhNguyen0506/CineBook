<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class AdminLogoutTest extends TestCase
{
    public function test_admin_sees_admin_logout_route_in_client_navbar(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->blade('<x-navbar />')
            ->assertSee('action="'.route('admin.logout').'"', false)
            ->assertDontSee('action="'.route('logout').'"', false);
    }

    public function test_admin_can_log_out_from_client_pages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }
}
