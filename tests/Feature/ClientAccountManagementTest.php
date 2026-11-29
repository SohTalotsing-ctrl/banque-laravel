<?php

namespace Tests\Feature;

use App\Models\BankTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ClientAccountManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_and_view_a_client_account(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.client-accounts.store'), [
            'name' => 'Client Test',
            'email' => 'client.test@example.com',
            'password' => 'secret-password',
            'cnic' => '1234567890123',
            'account_type' => 'saving',
            'city' => 'Paris',
            'address' => '1 rue de la Banque',
            'balance' => '750.50',
            'source_of_income' => 'Salary',
            'phone' => '0123456789',
            'image' => UploadedFile::fake()->createWithContent(
                'customer.png',
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/l2cAAAAASUVORK5CYII=')
            ),
        ]);

        $response->assertRedirect(route('admin.home'));
        $this->assertDatabaseHas('users', [
            'email' => 'client.test@example.com',
            'role' => 'client',
        ]);

        $client = User::where('email', 'client.test@example.com')->firstOrFail();
        $account = $client->bankAccounts()->sole();
        $this->assertMatchesRegularExpression('/^\d{10}$/', $account->account_number);
        $this->assertSame('750.50', $account->balance);
        $this->assertSame('750.50', $account->incomingTransactions()->sole()->amount);
        Storage::disk('public')->assertExists($client->customerProfile->image_path);

        $this->actingAs($admin)
            ->get(route('admin.home'))
            ->assertOk()
            ->assertSee('Client Test')
            ->assertSee($account->account_number);

        $this->get(route('admin.client-accounts.show', $account))
            ->assertOk()
            ->assertSee('Client Test')
            ->assertSee('1234567890123');

        $this->actingAs($client)
            ->get('/client/accounts')
            ->assertOk()
            ->assertSee($account->account_number);
    }

    public function test_client_cannot_create_an_account_from_admin_route(): void
    {
        $client = User::factory()->create(['role' => 'client']);

        $this->actingAs($client)
            ->post(route('admin.client-accounts.store'))
            ->assertForbidden();
    }

    public function test_account_creation_rejects_an_opening_deposit_below_minimum(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->from(route('admin.client-accounts.create'))
            ->post(route('admin.client-accounts.store'), [
                'name' => 'Client Test',
                'email' => 'client.test@example.com',
                'password' => 'secret-password',
                'cnic' => '1234567890123',
                'account_type' => 'saving',
                'city' => 'Paris',
                'address' => '1 rue de la Banque',
                'balance' => '100',
                'source_of_income' => 'Salary',
                'phone' => '0123456789',
            ]);

        $response->assertSessionHasErrors('balance');
        $this->assertDatabaseMissing('users', ['email' => 'client.test@example.com']);
    }

    public function test_admin_can_update_client_information_without_changing_balance(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $client = User::factory()->create([
            'name' => 'Original Name',
            'email' => 'original@example.com',
            'role' => 'client',
        ]);
        $profile = $client->customerProfile()->create([
            'cnic' => '1234567890123',
            'city' => 'Paris',
            'address' => 'Old address',
            'phone' => '0123456789',
            'source_of_income' => 'Salary',
        ]);
        $account = $client->bankAccounts()->create([
            'account_number' => '1000000001',
            'account_type' => 'saving',
            'balance' => '750.50',
        ]);
        $originalPassword = $client->password;

        $this->actingAs($admin)
            ->get(route('admin.client-accounts.edit', $account))
            ->assertOk()
            ->assertSee('Edit Account')
            ->assertDontSee('name="balance"');

        $response = $this->actingAs($admin)->put(
            route('admin.client-accounts.update', $account),
            [
                'name' => 'Updated Name',
                'email' => 'updated@example.com',
                'password' => '',
                'cnic' => $profile->cnic,
                'account_type' => 'current',
                'city' => 'Lyon',
                'address' => 'New address',
                'source_of_income' => 'Business',
                'phone' => '0987654321',
            ]
        );

        $response->assertRedirect(route('admin.client-accounts.show', $account));
        $this->assertDatabaseHas('users', [
            'id' => $client->id,
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
        ]);
        $this->assertDatabaseHas('customer_profiles', [
            'id' => $profile->id,
            'city' => 'Lyon',
            'address' => 'New address',
        ]);
        $this->assertSame('current', $account->fresh()->account_type);
        $this->assertSame('750.50', $account->fresh()->balance);
        $this->assertSame($originalPassword, $client->fresh()->password);
        $this->assertTrue(Hash::check('password', $client->fresh()->password));
    }

    public function test_admin_can_delete_account_with_only_its_opening_deposit(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $client = User::factory()->create(['role' => 'client']);
        $account = $client->bankAccounts()->create([
            'account_number' => '1000000001',
            'account_type' => 'saving',
            'balance' => '500.00',
        ]);
        $openingDeposit = $account->incomingTransactions()->create([
            'type' => 'deposit',
            'amount' => '500.00',
            'reference' => 'OPENING-'.$account->account_number,
            'description' => 'Initial account deposit',
        ]);

        $response = $this->actingAs($admin)->delete(
            route('admin.client-accounts.destroy', $account)
        );

        $response->assertRedirect(route('admin.home'));
        $this->assertDatabaseMissing('bank_accounts', ['id' => $account->id]);
        $this->assertDatabaseMissing('bank_transactions', ['id' => $openingDeposit->id]);
        $this->assertDatabaseHas('users', ['id' => $client->id]);
    }

    public function test_admin_cannot_delete_account_with_transaction_history(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'client']);
        $sender = User::factory()->create(['role' => 'client']);
        $account = $owner->bankAccounts()->create([
            'account_number' => '1000000001',
            'account_type' => 'saving',
            'balance' => '600.00',
        ]);
        $senderAccount = $sender->bankAccounts()->create([
            'account_number' => '1000000002',
            'account_type' => 'saving',
            'balance' => '700.00',
        ]);
        $account->incomingTransactions()->create([
            'type' => 'deposit',
            'amount' => '600.00',
            'reference' => 'OPENING-'.$account->account_number,
        ]);
        $transaction = BankTransaction::create([
            'from_account_id' => $senderAccount->id,
            'to_account_id' => $account->id,
            'type' => 'transfer',
            'amount' => '25.00',
            'reference' => 'TRANSFER-001',
        ]);

        $response = $this->actingAs($admin)->delete(
            route('admin.client-accounts.destroy', $account)
        );

        $response->assertRedirect(route('admin.home'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('bank_accounts', ['id' => $account->id]);
        $this->assertDatabaseHas('bank_transactions', ['id' => $transaction->id]);
    }
}
