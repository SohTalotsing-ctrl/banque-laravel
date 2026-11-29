<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use Illuminate\Http\Request;

class CashierController extends Controller
{
    public function home()
    {
        return view('cashier.home');
    }
    public function accountInfo(Request $request)
    {
        $accountNumber = $request->query('account_number');

        if (! is_string($accountNumber) || trim($accountNumber) === '' || strlen($accountNumber) > 32) {
            return redirect()
                ->route('cashier.home')
                ->with('error', 'Saisis un numéro de compte valide.');
        }

        $account = BankAccount::with('user.customerProfile')
            ->where('account_number', trim($accountNumber))
            ->first();

        if ($account === null) {
            return redirect()
                ->route('cashier.home')
                ->withInput(['account_number' => $accountNumber])
                ->with('error', 'Aucun compte ne correspond à ce numéro.');
        }

        return view('cashier.account-info', compact('account'));
    }
}
