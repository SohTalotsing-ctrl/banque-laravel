
@extends('layouts.admin')

@section('title', 'Accueil Manager - MCB Bank')

@section('content')

<!-- Tableau de bord : liste des comptes bancaires -->
<div class="container">

    <div class="card w-100 text-center shadowBlue">

        <div class="card-header">
            All accounts
            <a href="{{ route('admin.client-accounts.create') }}" class="btn btn-primary btn-sm float-right">
                Add Client Account
            </a>
        </div>

        <div class="card-body">

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <table class="table table-bordered table-sm bg-dark text-white">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Holder Name</th>
                        <th>Account No.</th>
                        <th>Branch Name</th>
                        <th>Current Balance</th>
                        <th>Account type</th>
                        <th>Contact</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($accounts as $account)
                        <tr>
                            <th>{{ $loop->iteration }}</th>
                            <td>{{ $account->user->name }}</td>
                            <td>{{ $account->account_number }}</td>
                            <td>{{ $account->branch_name ?? '-' }}</td>
                            <td>Rs.{{ number_format((float) $account->balance, 2) }}</td>
                            <td>{{ ucfirst($account->account_type) }}</td>
                            <td>{{ $account->user->customerProfile->phone ?? '-' }}</td>
                            <td>
                                <a href="{{ route('admin.client-accounts.show', $account) }}"
                                   class="btn btn-success btn-sm">
                                    View
                                </a>
                                <a href="{{ route('admin.notices.create', $account->user) }}"
                                   class="btn btn-info btn-sm">
                                    Send Notice
                                </a>
                                <a href="{{ route('admin.client-accounts.edit', $account) }}"
                                   class="btn btn-primary btn-sm">
                                    Edit
                                </a>
                                <form method="POST"
                                      action="{{ route('admin.client-accounts.destroy', $account) }}"
                                      class="d-inline"
                                      onsubmit="return confirm('Delete this client account?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">No client accounts have been created yet.</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>

        <div class="card-footer text-muted">
            MCB Bank
        </div>

    </div>

</div>

@endsection
