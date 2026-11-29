@extends('layouts.admin')

@section('title', 'Edit Cashier Account - MCB Bank')

@section('content')

<div class="container">
    <div class="card w-75 mx-auto">
        <div class="card-header">
            Edit Cashier Account
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.cashiers.update', $cashier) }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name">Name</label>
                    <input id="name" type="text" name="name" class="form-control"
                           value="{{ old('name', $cashier->name) }}" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" class="form-control"
                           value="{{ old('email', $cashier->email) }}" required>
                </div>

                <div class="form-group">
                    <label for="password">New Password</label>
                    <input id="password" type="password" name="password" class="form-control"
                           placeholder="Leave empty to keep current password">
                </div>

                <button type="submit" class="btn btn-primary">Save Changes</button>
                <a href="{{ route('admin.accounts.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>

        <div class="card-footer text-muted">
            MCB Bank
        </div>
    </div>
</div>

@endsection
