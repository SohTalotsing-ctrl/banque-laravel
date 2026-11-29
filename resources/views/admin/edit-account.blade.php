@extends('layouts.admin')

@section('title', 'Edit Client Account - MCB Bank')

@section('content')

<div class="container">
    <div class="card w-100 text-center shadowBlue">
        <div class="card-header">
            Edit Account #{{ $bankAccount->account_number }}
        </div>

        <div class="card-body bg-dark text-white">
            <form method="POST"
                  action="{{ route('admin.client-accounts.update', $bankAccount) }}"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @if ($errors->any())
                    <div class="alert alert-danger text-left">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table text-white">
                        <tbody>
                            <tr>
                                <th>Name</th>
                                <td>
                                    <input type="text" name="name" class="form-control"
                                           value="{{ old('name', $bankAccount->user->name) }}" required>
                                </td>
                                <th>Email</th>
                                <td>
                                    <input type="email" name="email" class="form-control"
                                           value="{{ old('email', $bankAccount->user->email) }}" required>
                                </td>
                            </tr>
                            <tr>
                                <th>CNIC</th>
                                <td>
                                    <input type="text" name="cnic" class="form-control"
                                           value="{{ old('cnic', $bankAccount->user->customerProfile->cnic) }}" required>
                                </td>
                                <th>Account Type</th>
                                <td>
                                    <select name="account_type" class="form-control" required>
                                        <option value="saving" @selected(old('account_type', $bankAccount->account_type) === 'saving')>Saving</option>
                                        <option value="current" @selected(old('account_type', $bankAccount->account_type) === 'current')>Current</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <th>City</th>
                                <td>
                                    <input type="text" name="city" class="form-control"
                                           value="{{ old('city', $bankAccount->user->customerProfile->city) }}" required>
                                </td>
                                <th>Address</th>
                                <td>
                                    <input type="text" name="address" class="form-control"
                                           value="{{ old('address', $bankAccount->user->customerProfile->address) }}" required>
                                </td>
                            </tr>
                            <tr>
                                <th>Phone</th>
                                <td>
                                    <input type="text" name="phone" class="form-control"
                                           value="{{ old('phone', $bankAccount->user->customerProfile->phone) }}" required>
                                </td>
                                <th>Source of income</th>
                                <td>
                                    <input type="text" name="source_of_income" class="form-control"
                                           value="{{ old('source_of_income', $bankAccount->user->customerProfile->source_of_income) }}" required>
                                </td>
                            </tr>
                            <tr>
                                <th>Account Number</th>
                                <td class="align-middle">{{ $bankAccount->account_number }}</td>
                                <th>Current Balance</th>
                                <td class="align-middle">Rs.{{ number_format((float) $bankAccount->balance, 2) }}</td>
                            </tr>
                            <tr>
                                <th>New Password</th>
                                <td>
                                    <input type="password" name="password" class="form-control"
                                           placeholder="Leave empty to keep current password">
                                </td>
                                <th>New Photo</th>
                                <td>
                                    <input type="file" name="image" accept="image/*" class="form-control">
                                </td>
                            </tr>
                            <tr>
                                <td colspan="4">
                                    <button type="submit" class="btn btn-primary btn-sm">Save Changes</button>
                                    <a href="{{ route('admin.client-accounts.show', $bankAccount) }}"
                                       class="btn btn-secondary btn-sm">Cancel</a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </form>
        </div>

        <div class="card-footer text-muted">
            MCB Bank
        </div>
    </div>
</div>

@endsection
