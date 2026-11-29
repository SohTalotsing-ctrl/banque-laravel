
@extends('layouts.client')

@section('title', 'Transfer Details - MCB Bank')

@section('content')

<!-- Début du contenu : détails et exécution du transfert -->
<div class="row w-100" style="padding: 11px">

    <div class="col">

        <div class="card text-center w-75 mx-auto">

            <div class="card-header">
                Funds Transfer
            </div>

            <div class="card-body">

                <div class="row">

                    <!-- Informations du bénéficiaire -->
                    <div class="col">

                        <h5>Account Information</h5>

                        Account No.
                        <input type="text"
                               class="form-control"
                               value="10054777"
                               readonly>

                        Account Holder Name.
                        <input type="text"
                               class="form-control"
                               value="Ali khan"
                               readonly>

                        Account Holder Bank Name.
                        <input type="text"
                               class="form-control"
                               value="MCB Bank"
                               readonly>

                    </div>

                    <!-- Formulaire de transfert -->
                    <div class="col">

                        <h5>Transfer Information</h5>

                        <form method="POST" action="#">
                            @csrf

                            <div class="form-group">

                                <input type="number"
                                       name="amount"
                                       class="form-control my-2"
                                       placeholder="Enter Amount to Transfer"
                                       min="1"
                                       required>

                            </div>

                            <button type="button"
                                    class="btn btn-primary btn-block btn-sm my-1">
                                Tranfer
                            </button>

                        </form>

                    </div>

                </div>

            </div>

            <!-- Historique des transferts -->
            <div class="card-header">
                Transfer History
            </div>

            <div class="card-body">

                <div class="alert alert-success">
                    Transfer have been made for Rs.200
                    from your account at 2022-03-28 15:35:46
                    in account no.10054777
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
