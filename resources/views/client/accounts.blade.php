
@extends('layouts.client')

@section('title', 'Informations du compte - MCB Bank')

@section('content')

<!-- Affichage des informations du compte bancaire -->

<div class="container">

    @forelse ($accounts as $account)
    <div class="card w-75 mx-auto mb-4">

        <!-- En-tête de la carte -->
        <div class="card-header text-center">
            Your account Information
        </div>

        <div class="card-body">

            <!-- Photo du titulaire du compte -->
            <div class="text-center">

                @if ($account->user->customerProfile->image_path)
                <img src="{{ asset('storage/'.$account->user->customerProfile->image_path) }}"
                     height="150"
                     width="150"
                     alt="Photo du titulaire"
                     class="rounded-circle m-2"
                     style="border:5px solid #555;">
                @endif

            </div>

            <!-- Tableau des informations bancaires -->
            <table class="table table-striped table-dark w-75 mx-auto">

                <thead>
                    <tr>
                        <td scope="col">Account No.</td>
                        <th scope="col">{{ $account->account_number }}</th>
                    </tr>
                </thead>

                <tbody>

                    <tr>
                        <th scope="row">Branch</th>
                        <td>{{ $account->branch_name ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th scope="row">Branch Code</th>
                        <td>{{ $account->branch_code ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th scope="row">Account Type</th>
                        <td>{{ ucfirst($account->account_type) }}</td>
                    </tr>

                    <tr>
                        <th scope="row">Account Created</th>
                        <td>{{ $account->created_at->format('Y-m-d H:i:s') }}</td>
                    </tr>

                </tbody>

            </table>

        </div>

        <!-- Pied de la carte -->
        <div class="card-footer text-muted">
            MCB Bank
        </div>
    </div>
    @empty
        <div class="alert alert-info w-75 mx-auto">No bank accounts are linked to your profile yet.</div>
    @endforelse

</div>

@endsection
