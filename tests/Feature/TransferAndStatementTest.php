<?php

namespace Tests\Feature;

use App\Models\BankTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransferAndStatementTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_can_transfer_money_and_see_it_in_the_statement(): void
    {
        $sender = User::factory()->create(['role' => 'client']);
        $recipient = User::factory()->create(['role' => 'client']);
        $source = $sender->bankAccounts()->create([
            'account_number' => '1000000001',
            'account_type' => 'saving',
            'balance' => '500.00',
        ]);
        $destination = $recipient->bankAccounts()->create([
            'account_number' => '1000000002',
            'account_type' => 'current',
            'balance' => '100.00',
        ]);

        $response = $this->actingAs($sender)->post(route('client.transfer.store'), [
            'sender_account_id' => $source->id,
            'receiver_account_number' => $destination->account_number,
            'amount' => '125.25',
            'description' => 'Rent contribution',
        ]);

        $response->assertRedirect(route('client.transfer'));
        $this->assertSame('374.75', $source->fresh()->balance);
        $this->assertSame('225.25', $destination->fresh()->balance);

        $transaction = BankTransaction::sole();
        $this->assertSame('transfer', $transaction->type);
        $this->assertSame('125.25', $transaction->amount);
        $this->assertSame($source->id, $transaction->from_account_id);
        $this->assertSame($destination->id, $transaction->to_account_id);

        $this->get(route('client.statements'))
            ->assertOk()
            ->assertSee('Outgoing transfer')
            ->assertSee($destination->account_number)
            ->assertSee('Rent contribution')
            ->assertSee('Rs.374.75');
    }

    public function test_transfer_is_rejected_when_source_balance_is_insufficient(): void
    {
        $sender = User::factory()->create(['role' => 'client']);
        $recipient = User::factory()->create(['role' => 'client']);
        $source = $sender->bankAccounts()->create([
            'account_number' => '1000000001',
            'account_type' => 'saving',
            'balance' => '100.00',
        ]);
        $destination = $recipient->bankAccounts()->create([
            'account_number' => '1000000002',
            'account_type' => 'saving',
            'balance' => '50.00',
        ]);

        $response = $this->actingAs($sender)->from(route('client.transfer'))
            ->post(route('client.transfer.store'), [
                'sender_account_id' => $source->id,
                'receiver_account_number' => $destination->account_number,
                'amount' => '100.01',
            ]);

        $response->assertSessionHasErrors('amount');
        $this->assertSame('100.00', $source->fresh()->balance);
        $this->assertSame('50.00', $destination->fresh()->balance);
        $this->assertSame(0, BankTransaction::count());
    }

    public function test_client_cannot_transfer_from_another_clients_account(): void
    {
        $client = User::factory()->create(['role' => 'client']);
        $otherClient = User::factory()->create(['role' => 'client']);
        $recipient = User::factory()->create(['role' => 'client']);
        $foreignAccount = $otherClient->bankAccounts()->create([
            'account_number' => '1000000001',
            'account_type' => 'saving',
            'balance' => '500.00',
        ]);
        $destination = $recipient->bankAccounts()->create([
            'account_number' => '1000000002',
            'account_type' => 'saving',
            'balance' => '0.00',
        ]);

        $response = $this->actingAs($client)->from(route('client.transfer'))
            ->post(route('client.transfer.store'), [
                'sender_account_id' => $foreignAccount->id,
                'receiver_account_number' => $destination->account_number,
                'amount' => '10.00',
            ]);

        $response->assertSessionHasErrors('sender_account_id');
        $this->assertSame('500.00', $foreignAccount->fresh()->balance);
        $this->assertSame(0, BankTransaction::count());
    }

    public function test_statement_contains_only_transactions_for_the_authenticated_client(): void
    {
        $client = User::factory()->create(['role' => 'client']);
        $recipient = User::factory()->create(['role' => 'client']);
        $unrelated = User::factory()->create(['role' => 'client']);
        $source = $client->bankAccounts()->create([
            'account_number' => '1000000001',
            'account_type' => 'saving',
            'balance' => '500.00',
        ]);
        $destination = $recipient->bankAccounts()->create([
            'account_number' => '1000000002',
            'account_type' => 'saving',
            'balance' => '100.00',
        ]);
        $unrelatedAccount = $unrelated->bankAccounts()->create([
            'account_number' => '1000000003',
            'account_type' => 'saving',
            'balance' => '300.00',
        ]);

        BankTransaction::create([
            'from_account_id' => $source->id,
            'to_account_id' => $destination->id,
            'type' => 'transfer',
            'amount' => '25.00',
            'reference' => 'CLIENT-TRANSFER-001',
        ]);
        BankTransaction::create([
            'from_account_id' => null,
            'to_account_id' => $unrelatedAccount->id,
            'type' => 'deposit',
            'amount' => '300.00',
            'reference' => 'UNRELATED-DEPOSIT',
        ]);

        $this->actingAs($client)
            ->get(route('client.statements'))
            ->assertOk()
            ->assertSee('Outgoing transfer')
            ->assertSee($destination->account_number)
            ->assertDontSee($unrelatedAccount->account_number);
    }
}
