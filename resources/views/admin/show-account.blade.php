
@extends('layouts.admin')

@section('title', 'Account Profile - MCB Bank')

@section('content')

<!-- Début du contenu : profil détaillé du titulaire du compte -->
<div class="container">
    <div class="card w-100 text-center shadowBlue">

        <div class="card-header">
            Account profile for {{ $bankAccount->user->name }}
            <kbd>#{{ $bankAccount->account_number }}</kbd>
        </div>

        <div class="card-body bg-dark text-white">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="text-center">
                @if ($bankAccount->user->customerProfile->image_path)
                    <img src="{{ asset('storage/'.$bankAccount->user->customerProfile->image_path) }}"
                         height="100"
                         width="100"
                         alt="Customer profile"
                         class="rounded-circle m-2"
                         style="border: 2px solid #FFF;">
                @endif
            </div>

            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <td>Name</td>
                        <th>{{ $bankAccount->user->name }}</th>
                        <td>Account No</td>
                        <th>{{ $bankAccount->account_number }}</th>
                    </tr>

                    <tr>
                        <td>Branch Name</td>
                        <th>{{ $bankAccount->branch_name ?? '-' }}</th>
                        <td>Brach Code</td>
                        <th>{{ $bankAccount->branch_code ?? '-' }}</th>
                    </tr>

                    <tr>
                        <td>Current Balance</td>
                        <th>Rs.{{ number_format((float) $bankAccount->balance, 2) }}</th>
                        <td>Account Type</td>
                        <th>{{ ucfirst($bankAccount->account_type) }}</th>
                    </tr>

                    <tr>
                        <td>Cnic</td>
                        <th>{{ $bankAccount->user->customerProfile->cnic }}</th>
                        <td>City</td>
                        <th>{{ $bankAccount->user->customerProfile->city }}</th>
                    </tr>

                    <tr>
                        <td>Contact Number</td>
                        <th>{{ $bankAccount->user->customerProfile->phone ?? '-' }}</th>
                        <td>Address</td>
                        <th>{{ $bankAccount->user->customerProfile->address }}</th>
                    </tr>
                </tbody>
            </table>

        </div>

        <div class="card-footer text-muted">
            MCB Bank
        </div>

        <div class="card-footer">
            <a href="{{ route('admin.notices.create', $bankAccount->user) }}"
               class="btn btn-info btn-sm">Send Notice</a>
            <a href="{{ route('admin.client-accounts.edit', $bankAccount) }}"
               class="btn btn-primary btn-sm">Edit Account</a>
            <form method="POST"
                  action="{{ route('admin.client-accounts.destroy', $bankAccount) }}"
                  class="d-inline"
                  onsubmit="return confirm('Delete this client account?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">Delete Account</button>
            </form>
            <a href="{{ route('admin.home') }}" class="btn btn-secondary btn-sm">Back</a>
        </div>

    </div>
</div>
<!-- Fin du contenu -->

@endsection
