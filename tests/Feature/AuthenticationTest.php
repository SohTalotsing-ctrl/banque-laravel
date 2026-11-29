<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_redirects_admin_to_admin_home(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect('/admin/home');
    }

    public function test_client_cannot_access_admin_page(): void
    {
        $user = User::factory()->create(['role' => 'client']);

        $response = $this->actingAs($user)->get('/admin/home');

        $response->assertForbidden();
    }

    public function test_each_role_can_only_access_its_own_dashboard(): void
    {
        $roleRoutes = [
            'admin' => ['/admin/home', ['/client/home', '/cashier/home']],
            'client' => ['/client/home', ['/admin/home', '/cashier/home']],
            'cashier' => ['/cashier/home', ['/admin/home', '/client/home']],
        ];

        foreach ($roleRoutes as $role => [$allowedRoute, $forbiddenRoutes]) {
            $user = User::factory()->create(['role' => $role]);

            $this->actingAs($user)->get($allowedRoute)->assertOk();

            foreach ($forbiddenRoutes as $forbiddenRoute) {
                $this->get($forbiddenRoute)->assertForbidden();
            }
        }
    }

    public function test_guests_are_redirected_to_login_from_protected_areas(): void
    {
        foreach (['/admin/home', '/client/home', '/cashier/home'] as $path) {
            $this->get($path)->assertRedirect('/login');
        }
    }
}
