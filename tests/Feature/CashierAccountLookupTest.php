<?php

namespace Tests\Feature;

use App\Models\BankAccount;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CashierAccountLookupTest extends TestCase
{
    use RefreshDatabase;

    public function test_cashier_can_search_for_an_account_and_view_its_database_details(): void
    {
        $cashier = User::factory()->create(['role' => 'cashier']);
        $client = User::factory()->create([
            'name' => 'Amina Client',
            'role' => 'client',
        ]);
        BankAccount::create([
            'user_id' => $client->id,
            'account_number' => '12345',
            'account_type' => 'saving',
            'balance' => 16200,
        ]);

        $this->actingAs($cashier)
            ->get(route('cashier.account-info', ['account_number' => '12345']))
            ->assertOk()
            ->assertSee('12345')
            ->assertSee('Amina Client')
            ->assertSee('Rs.16,200.00')
            ->assertSee('Saving');
    }

    public function test_cashier_gets_a_clear_message_when_the_account_does_not_exist(): void
    {
        $cashier = User::factory()->create(['role' => 'cashier']);

        $this->actingAs($cashier)
            ->get(route('cashier.account-info', ['account_number' => 'unknown']))
            ->assertRedirect(route('cashier.home'))
            ->assertSessionHas('error', 'Aucun compte ne correspond à ce numéro.');
    }

    public function test_client_cannot_search_for_accounts_from_the_cashier_area(): void
    {
        $client = User::factory()->create(['role' => 'client']);

        $this->actingAs($client)
            ->get(route('cashier.account-info', ['account_number' => '12345']))
            ->assertForbidden();
    }
}
