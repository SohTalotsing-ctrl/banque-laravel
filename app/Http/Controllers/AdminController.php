<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use App\Models\BankTransaction;
use App\Models\Feedback;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use RuntimeException;
use Throwable;

class AdminController extends Controller
{
    public function home()
    {
        $accounts = BankAccount::with(['user.customerProfile'])
            ->latest()
            ->get();

        return view('admin.home', compact('accounts'));
    }

    public function accounts()
    {
        $cashiers = User::where('role', 'cashier')
            ->latest()
            ->get();

        return view('admin.accounts', compact('cashiers'));
    }

    public function feedback()
    {
        $feedbacks = Feedback::with(['user.customerProfile', 'user.bankAccounts'])
            ->latest()
            ->paginate(25);

        return view('admin.feedback', compact('feedbacks'));
    }

    public function createAccount()
    {
        return view('admin.create-account');
    }

    public function createNotice(User $client)
    {
        $this->ensureClient($client);

        return view('admin.notice', compact('client'));
    }

    public function storeNotice(Request $request, User $client)
    {
        $this->ensureClient($client);
        $sender = $request->user();
        abort_unless($sender instanceof User, 401);

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $client->receivedNotices()->create([
            'sender_id' => $sender->getKey(),
            'message' => $validated['message'],
        ]);

        return redirect()
            ->route('admin.home')
            ->with('success', 'La notification a été envoyée au client.');
    }

    public function destroyFeedback(Feedback $feedback)
    {
        $feedback->delete();

        return redirect()
            ->route('admin.feedback.index')
            ->with('success', 'Le feedback a été supprimé.');
    }

    public function showAccount(BankAccount $bankAccount)
    {
        $bankAccount->load('user.customerProfile');

        return view('admin.show-account', compact('bankAccount'));
    }

    public function editAccount(BankAccount $bankAccount)
    {
        $bankAccount->load('user.customerProfile');
        abort_if($bankAccount->user->customerProfile === null, 409, 'Le profil client de ce compte est incomplet.');

        return view('admin.edit-account', compact('bankAccount'));
    }

    public function storeClientAccount(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'cnic' => ['required', 'string', 'max:30', 'unique:customer_profiles,cnic'],
            'account_type' => ['required', 'in:saving,current'],
            'city' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'balance' => ['required', 'numeric', 'min:500', 'decimal:0,2'],
            'source_of_income' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $imagePath = $validated['image']->store('customer-photos', 'public');

        if (! is_string($imagePath)) {
            throw new RuntimeException('Impossible d’enregistrer la photo du client.');
        }

        try {
            DB::transaction(function () use ($validated, $imagePath) {
                $user = User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'role' => 'client',
                ]);

                $user->customerProfile()->create([
                    'cnic' => $validated['cnic'],
                    'city' => $validated['city'],
                    'address' => $validated['address'],
                    'phone' => $validated['phone'],
                    'source_of_income' => $validated['source_of_income'],
                    'image_path' => $imagePath,
                ]);

                $accountNumber = $this->generateAccountNumber();
                $account = $user->bankAccounts()->create([
                    'account_number' => $accountNumber,
                    'account_type' => $validated['account_type'],
                    'balance' => $validated['balance'],
                ]);

                $account->incomingTransactions()->create([
                    'type' => 'deposit',
                    'amount' => $validated['balance'],
                    'reference' => 'OPENING-'.$accountNumber,
                    'description' => 'Initial account deposit',
                ]);
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($imagePath);

            throw $exception;
        }

        return redirect()
            ->route('admin.home')
            ->with('success', 'Le compte client a été créé avec succès.');
    }

    private function generateAccountNumber(): string
    {
        do {
            $accountNumber = (string) random_int(1000000000, 9999999999);
        } while (BankAccount::where('account_number', $accountNumber)->exists());

        return $accountNumber;
    }

    public function updateClientAccount(Request $request, BankAccount $bankAccount)
    {
        $bankAccount->load('user.customerProfile');
        $profile = $bankAccount->user->customerProfile;
        abort_if($profile === null, 409, 'Le profil client de ce compte est incomplet.');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($bankAccount->user_id),
            ],
            'password' => ['nullable', 'string', 'min:8'],
            'cnic' => [
                'required',
                'string',
                'max:30',
                Rule::unique('customer_profiles', 'cnic')->ignore($profile->id),
            ],
            'account_type' => ['required', 'in:saving,current'],
            'city' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'source_of_income' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $newImagePath = null;

        if (isset($validated['image'])) {
            $storedPath = $validated['image']->store('customer-photos', 'public');

            if (! is_string($storedPath)) {
                throw new RuntimeException('Impossible d’enregistrer la photo du client.');
            }

            $newImagePath = $storedPath;
        }

        $oldImagePath = $profile->image_path;

        try {
            DB::transaction(function () use ($validated, $bankAccount, $profile, $newImagePath) {
                $userData = [
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                ];

                if (! empty($validated['password'])) {
                    $userData['password'] = Hash::make($validated['password']);
                }

                $bankAccount->user->update($userData);

                $profileData = [
                    'cnic' => $validated['cnic'],
                    'city' => $validated['city'],
                    'address' => $validated['address'],
                    'source_of_income' => $validated['source_of_income'],
                    'phone' => $validated['phone'],
                ];

                if ($newImagePath !== null) {
                    $profileData['image_path'] = $newImagePath;
                }

                $profile->update($profileData);
                $bankAccount->update([
                    'account_type' => $validated['account_type'],
                ]);
            });
        } catch (Throwable $exception) {
            if ($newImagePath !== null) {
                Storage::disk('public')->delete($newImagePath);
            }

            throw $exception;
        }

        if ($newImagePath !== null && $oldImagePath !== null
            && ! Storage::disk('public')->delete($oldImagePath)) {
            Log::warning('Unable to remove the replaced customer profile image.', [
                'path' => $oldImagePath,
            ]);
        }

        return redirect()
            ->route('admin.client-accounts.show', $bankAccount)
            ->with('success', 'Les informations du compte client ont été mises à jour.');
    }

    public function destroyClientAccount(BankAccount $bankAccount)
    {
        $deleted = DB::transaction(function () use ($bankAccount) {
            $account = BankAccount::query()
                ->lockForUpdate()
                ->findOrFail($bankAccount->id);

            $transactions = $account->outgoingTransactions()
                ->orWhere('to_account_id', $account->id)
                ->lockForUpdate()
                ->get();

            $openingReference = 'OPENING-'.$account->account_number;
            $hasNonOpeningTransaction = $transactions->contains(
                fn (BankTransaction $transaction) => $transaction->type !== 'deposit'
                    || $transaction->from_account_id !== null
                    || (int) $transaction->to_account_id !== $account->id
                    || $transaction->reference !== $openingReference
            );

            if ($hasNonOpeningTransaction) {
                return false;
            }

            foreach ($transactions as $transaction) {
                $transaction->delete();
            }

            $account->delete();

            return true;
        });

        if (! $deleted) {
            return redirect()
                ->route('admin.home')
                ->with('error', 'Ce compte possède des opérations bancaires et ne peut pas être supprimé.');
        }

        return redirect()
            ->route('admin.home')
            ->with('success', 'Le compte client a été supprimé.');
    }

    // Enregistrer un nouveau compte caissier
    public function storeCashier(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'cashier',
        ]);

        return redirect()
            ->route('admin.accounts.index')
            ->with('success', 'Le compte caissier a été créé avec succès.');
    }

    public function editCashier(User $cashier)
    {
        $this->ensureCashier($cashier);

        return view('admin.edit-cashier', compact('cashier'));
    }

    public function updateCashier(Request $request, User $cashier)
    {
        $this->ensureCashier($cashier);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($cashier->id),
            ],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $cashier->name = $validated['name'];
        $cashier->email = $validated['email'];

        if (! empty($validated['password'])) {
            $cashier->password = Hash::make($validated['password']);
        }

        $cashier->save();

        return redirect()
            ->route('admin.accounts.index')
            ->with('success', 'Le compte caissier a été mis à jour.');
    }

    public function destroyCashier(User $cashier)
    {
        $this->ensureCashier($cashier);
        $cashier->delete();

        return redirect()
            ->route('admin.accounts.index')
            ->with('success', 'Le compte caissier a été supprimé.');
    }

    private function ensureCashier(User $user): void
    {
        abort_unless($user->role === 'cashier', 404);
    }

    private function ensureClient(User $user): void
    {
        abort_unless($user->role === 'client', 404);
    }
}
