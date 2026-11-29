<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use App\Models\BankTransaction;
use App\Models\Notice;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ClientController extends Controller
{
    public function home(Request $request)
    {
        $user = $this->authenticatedUser($request);

        $latestNotice = $user
            ->receivedNotices()
            ->latest()
            ->first();

        return view('client.home', compact('latestNotice'));
    }

    // Afficher les informations du compte bancaire
    public function accounts(Request $request)
    {
        $accounts = $this->authenticatedUser($request)
            ->bankAccounts()
            ->with('user.customerProfile')
            ->latest()
            ->get();

        return view('client.accounts', compact('accounts'));
    }

    public function transfer(Request $request)
    {
        $client = $this->authenticatedUser($request);
        $accounts = $client->bankAccounts()->latest()->get();
        $accountIds = $accounts->modelKeys();

        $transfers = BankTransaction::with(['fromAccount', 'toAccount'])
            ->where('type', 'transfer')
            ->where(function ($query) use ($accountIds) {
                $query->whereIn('from_account_id', $accountIds)
                    ->orWhereIn('to_account_id', $accountIds);
            })
            ->latest()
            ->limit(10)
            ->get();

        return view('client.transfer', compact('accounts', 'accountIds', 'transfers'));
    }

    public function storeTransfer(Request $request)
    {
        $validated = $request->validate([
            'sender_account_id' => ['required', 'integer'],
            'receiver_account_number' => ['required', 'string', 'max:32'],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:9999999999999.99', 'decimal:0,2'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $userId = (int) $this->authenticatedUser($request)->getKey();

        DB::transaction(function () use ($validated, $userId) {
            $destinationId = BankAccount::where('account_number', $validated['receiver_account_number'])
                ->value('id');

            if ($destinationId === null) {
                throw ValidationException::withMessages([
                    'receiver_account_number' => 'Le compte destinataire est introuvable.',
                ]);
            }

            $accountIds = [
                (int) $validated['sender_account_id'],
                (int) $destinationId,
            ];
            sort($accountIds, SORT_NUMERIC);

            $accounts = BankAccount::whereIn('id', $accountIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $source = $accounts->get((int) $validated['sender_account_id']);
            $destination = $accounts->get((int) $destinationId);

            if ($source === null || (int) $source->user_id !== $userId) {
                throw ValidationException::withMessages([
                    'sender_account_id' => 'Le compte source ne vous appartient pas.',
                ]);
            }

            if ($destination === null) {
                throw ValidationException::withMessages([
                    'receiver_account_number' => 'Le compte destinataire est introuvable.',
                ]);
            }

            if ($source->id === $destination->id) {
                throw ValidationException::withMessages([
                    'receiver_account_number' => 'Le compte destinataire doit être différent du compte source.',
                ]);
            }

            if (User::whereKey($destination->user_id)->value('role') !== 'client') {
                throw ValidationException::withMessages([
                    'receiver_account_number' => 'Le compte destinataire ne peut pas recevoir de transfert.',
                ]);
            }

            $amountCents = $this->amountToCents((string) $validated['amount']);
            $sourceBalanceCents = $this->amountToCents((string) $source->balance);
            $destinationBalanceCents = $this->amountToCents((string) $destination->balance);
            $maximumBalanceCents = 999999999999999;

            if ($sourceBalanceCents < $amountCents) {
                throw ValidationException::withMessages([
                    'amount' => 'Le solde du compte source est insuffisant.',
                ]);
            }

            if ($destinationBalanceCents + $amountCents > $maximumBalanceCents) {
                throw ValidationException::withMessages([
                    'amount' => 'Le solde du compte destinataire dépasserait la limite autorisée.',
                ]);
            }

            $source->balance = $this->centsToAmount($sourceBalanceCents - $amountCents);
            $destination->balance = $this->centsToAmount($destinationBalanceCents + $amountCents);
            $source->save();
            $destination->save();

            BankTransaction::create([
                'from_account_id' => $source->id,
                'to_account_id' => $destination->id,
                'type' => 'transfer',
                'amount' => $this->centsToAmount($amountCents),
                'reference' => (string) Str::uuid(),
                'description' => $validated['description'] ?? null,
            ]);
        });

        return redirect()
            ->route('client.transfer')
            ->with('success', 'Le transfert a été effectué avec succès.');
    }

    public function statements(Request $request)
    {
        $accountIds = $this->authenticatedUser($request)
            ->bankAccounts()
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $transactions = BankTransaction::with(['fromAccount', 'toAccount'])
            ->where(function ($query) use ($accountIds) {
                $query->whereIn('from_account_id', $accountIds)
                    ->orWhereIn('to_account_id', $accountIds);
            })
            ->latest()
            ->paginate(25);

        return view('client.statements', compact('transactions', 'accountIds'));
    }

    public function feedback(Request $request)
    {
        $feedbacks = $this->authenticatedUser($request)
            ->feedbacks()
            ->latest()
            ->get();

        return view('client.feedback', compact('feedbacks'));
    }

    public function storeFeedback(Request $request)
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $this->authenticatedUser($request)->feedbacks()->create($validated);

        return redirect()
            ->route('client.feedback')
            ->with('success', 'Votre message a été envoyé.');
    }

    public function notice(Request $request)
    {
        $notices = $this->authenticatedUser($request)
            ->receivedNotices()
            ->with('sender')
            ->latest()
            ->paginate(20);

        return view('client.notice', compact('notices'));
    }

    public function markNoticeRead(Request $request, Notice $notice)
    {
        abort_unless(
            (int) $notice->user_id === (int) $this->authenticatedUser($request)->getKey(),
            404
        );

        if ($notice->read_at === null) {
            $notice->update(['read_at' => now()]);
        }

        return redirect()
            ->route('client.notice')
            ->with('success', 'La notification a été marquée comme lue.');
    }

    // Afficher les détails d'un transfert bancaire
    public function transferDetails()
    {
        return view('client.transfer-details');
    }

    private function amountToCents(string $amount): int
    {
        [$whole, $fraction] = array_pad(explode('.', $amount, 2), 2, '');

        return ((int) $whole * 100) + (int) str_pad($fraction, 2, '0');
    }

    private function centsToAmount(int $cents): string
    {
        return intdiv($cents, 100).'.'.str_pad((string) ($cents % 100), 2, '0', STR_PAD_LEFT);
    }

    private function authenticatedUser(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 401);

        return $user;
    }
}
