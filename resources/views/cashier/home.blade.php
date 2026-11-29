
@extends('layouts.cashier')

@section('title', 'Accueil Caissier - MCB Bank')

@section('content')

<!-- Début du contenu : recherche des informations d'un compte -->
<div class="row w-100" style="padding: 11px">

    <div class="col">

        <div class="card text-center w-75 mx-auto">

            <div class="card-header">
                Account Information
            </div>

            <div class="card-body">

                <form method="GET" action="{{ route('cashier.account-info') }}">

                    <div class="alert alert-success w-50 mx-auto">
                        <h5>Enter Account Number</h5>

                        @if (session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        <div class="form-group">
                            <input type="text"
                                   name="account_number"
                                   class="form-control"
                                   value="{{ old('account_number') }}"
                                   placeholder="Enter Account number"
                                   required>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block btn-sm my-1">
                            Get Account Info
                        </button>

                    </div>

                </form>

            </div>

            <div class="card-footer text-muted">
                MCB Bank
            </div>

        </div>

    </div>

</div>
<!-- Fin du contenu -->

@endsection
