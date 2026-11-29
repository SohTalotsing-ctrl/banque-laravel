
@extends('layouts.admin')

@section('title', 'Comptes des caissiers - MCB Bank')

@section('content')

<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h4>All Staff Accounts</h4>

            <button type="button"
                    class="btn btn-primary"
                    data-toggle="modal"
                    data-target="#exampleModal">
                Add New Account
            </button>
        </div>

        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Account Type</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($cashiers as $cashier)
                            <tr>
                                <td>{{ $cashier->name }}</td>
                                <td>{{ $cashier->email }}</td>
                                <td>{{ ucfirst($cashier->role) }}</td>
                                <td>
                                    <a href="{{ route('admin.cashiers.edit', $cashier) }}"
                                       class="btn btn-info btn-sm">Edit</a>

                                    <form method="POST"
                                          action="{{ route('admin.cashiers.destroy', $cashier) }}"
                                          class="d-inline"
                                          onsubmit="return confirm('Delete this cashier account?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">No cashier accounts have been created yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">New Cashier Account</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <form method="POST" action="{{ route('admin.accounts.store') }}">
                @csrf

                <div class="modal-body">
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="name"
                               class="form-control"
                               value="{{ old('name') }}"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email"
                               class="form-control"
                               value="{{ old('email') }}"
                               placeholder="Enter email">
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password"
                               class="form-control"
                               placeholder="Enter password">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                            data-dismiss="modal">
                        Close
                    </button>

                    <button type="submit" class="btn btn-primary">
                        Save Account
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

@endsection
