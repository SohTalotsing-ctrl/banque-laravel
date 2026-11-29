
@extends('layouts.cashier')

@section('title', 'Account Information - MCB Bank')

@section('content')

<!-- Début du contenu : informations et transactions du compte -->
<div class="row w-100" style="padding: 11px">

    <div class="col">

        <div class="card text-center w-75 mx-auto">

            <div class="card-header">
                Account Information - #{{ $account->account_number }}
            </div>

            <div class="card-body">

                <div class="row">

                    <!-- Première colonne : informations du compte -->
                    <div class="col">

                        Account No.
                        <input type="text"
                               value="{{ $account->account_number }}"
                               name="otherNo"
                               class="form-control"
                               readonly
                               required>

                        Account Holder Name.
                        <input type="text"
                               class="form-control"
                               value="{{ $account->user->name }}"
                               readonly
                               required>

                        Account Holder Bank Name.
                        <input type="text"
                               class="form-control"
                               value="MCB Bank"
                               readonly
                               required>

                        Bank Balance
                        <input type="text"
                               class="form-control my-1"
                               value="Rs.{{ number_format((float) $account->balance, 2) }}"
                               readonly
                               required>

                        Account Type
                        <input type="text"
                               class="form-control my-1"
                               value="{{ ucfirst($account->account_type) }}"
                               readonly>

                        Contact Number
                        <input type="text"
                               class="form-control my-1"
                               value="{{ $account->user->customerProfile->phone ?? '-' }}"
                               readonly>
                    </div>

                    <div class="col">
                        <h5>Cashier Account Lookup</h5>
                        <p>The account details were retrieved from the bank database.</p>
                        <a href="{{ route('cashier.home') }}" class="btn btn-secondary btn-block btn-sm">
                            Search Another Account
                        </a>
                    </div>

                </div>

            </div>

            <div class="card-footer text-muted">
                MCB Bank
            </div>

        </div>

    </div>

</div>
<!-- Fin du contenu -->

@endsection
