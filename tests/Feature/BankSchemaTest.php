<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\BankTransaction;
use App\Models\User;
use Tests\TestCase;

class BankSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_have_multiple_accounts_and_related_records(): void
    {
        $client = User::factory()->create(['role' => 'client']);
        $admin = User::factory()->create(['role' => 'admin']);

        $client->customerProfile()->create([
            'cnic' => '1234567890123',
            'city' => 'Paris',
            'address' => '1 rue de la Banque',
        ]);

        $source = $client->bankAccounts()->create([
            'account_number' => '1000000001',
            'account_type' => 'saving',
            'balance' => 500.00,
        ]);

        $destination = $client->bankAccounts()->create([
            'account_number' => '1000000002',
            'account_type' => 'current',
            'balance' => 250.00,
        ]);

        $transaction = BankTransaction::create([
            'from_account_id' => $source->id,
            'to_account_id' => $destination->id,
            'type' => 'transfer',
            'amount' => 50.00,
            'reference' => 'TEST-TRANSFER-001',
        ]);

        $client->feedbacks()->create(['message' => 'Test feedback']);
        $client->receivedNotices()->create([
            'sender_id' => $admin->id,
            'message' => 'Test notice',
        ]);

        $this->assertSame(2, $client->bankAccounts()->count());
        $this->assertSame('1234567890123', $client->customerProfile->cnic);
        $this->assertSame($source->id, $transaction->fromAccount->id);
        $this->assertSame($destination->id, $transaction->toAccount->id);
        $this->assertSame(1, $client->feedbacks()->count());
        $this->assertSame(1, $client->receivedNotices()->count());
    }
}
