<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CashierManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_and_list_cashiers(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.accounts.store'), [
            'name' => 'Cashier Test',
            'email' => 'cashier.test@example.com',
            'password' => 'secret-password',
        ]);

        $response->assertRedirect(route('admin.accounts.index'));

        $cashier = User::where('email', 'cashier.test@example.com')->firstOrFail();
        $this->assertSame('cashier', $cashier->role);
        $this->assertTrue(Hash::check('secret-password', $cashier->password));

        $this->actingAs($admin)
            ->get(route('admin.accounts.index'))
            ->assertOk()
            ->assertSee('Cashier Test')
            ->assertSee('cashier.test@example.com')
            ->assertDontSee('secret-password');
    }

    public function test_admin_can_update_cashier_and_leave_password_unchanged(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $cashier = User::factory()->create([
            'name' => 'Old Cashier',
            'email' => 'old.cashier@example.com',
            'role' => 'cashier',
        ]);
        $originalPassword = $cashier->password;

        $this->actingAs($admin)
            ->get(route('admin.cashiers.edit', $cashier))
            ->assertOk()
            ->assertSee('Old Cashier');

        $response = $this->actingAs($admin)->put(
            route('admin.cashiers.update', $cashier),
            [
                'name' => 'Updated Cashier',
                'email' => 'updated.cashier@example.com',
                'password' => '',
            ]
        );

        $response->assertRedirect(route('admin.accounts.index'));
        $this->assertDatabaseHas('users', [
            'id' => $cashier->id,
            'name' => 'Updated Cashier',
            'email' => 'updated.cashier@example.com',
            'role' => 'cashier',
        ]);
        $this->assertSame($originalPassword, $cashier->fresh()->password);
    }

    public function test_admin_can_delete_a_cashier_but_not_another_role(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $cashier = User::factory()->create(['role' => 'cashier']);
        $client = User::factory()->create(['role' => 'client']);

        $this->actingAs($admin)
            ->delete(route('admin.cashiers.destroy', $cashier))
            ->assertRedirect(route('admin.accounts.index'));

        $this->assertDatabaseMissing('users', ['id' => $cashier->id]);

        $this->actingAs($admin)
            ->delete(route('admin.cashiers.destroy', $client))
            ->assertNotFound();

        $this->assertDatabaseHas('users', ['id' => $client->id]);
    }

    public function test_client_cannot_access_cashier_management(): void
    {
        $client = User::factory()->create(['role' => 'client']);

        $this->actingAs($client)
            ->get(route('admin.accounts.index'))
            ->assertForbidden();

        $this->actingAs($client)
            ->post(route('admin.accounts.store'))
            ->assertForbidden();
    }
}
