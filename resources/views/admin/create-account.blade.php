
@extends('layouts.admin')

@section('title', 'New Account - MCB Bank')

@section('content')

<!-- Formulaire de création d'un nouveau compte bancaire -->

<div class="container">
    <div class="card w-100 text-center shadowBlue">

        <!-- Titre du formulaire -->
        <div class="card-header">
            New Account Forum
        </div>

        <div class="card-body bg-dark text-white">

            <form method="POST"
                  action="{{ route('admin.client-accounts.store') }}"
                  enctype="multipart/form-data">

                @csrf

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

                            <!-- Nom et CNIC -->
                            <tr>
                                <th>Name</th>
                                <td>
                                    <input type="text"
                                           name="name"
                                           class="form-control input-sm"
                                           value="{{ old('name') }}"
                                           required>
                                </td>

                                <th>CNIC</th>
                                <td>
                                    <input type="text"
                                           name="cnic"
                                           class="form-control input-sm"
                                           value="{{ old('cnic') }}"
                                           required>
                                </td>
                            </tr>

                            <!-- Numéro et type de compte -->
                            <tr>
                                <th>Account Number</th>
                                <td class="align-middle">Generated automatically after saving</td>

                                <th>Account Type</th>
                                <td>
                                    <select class="form-control input-sm"
                                            name="account_type"
                                            required>
                                        <option value="current" @selected(old('account_type') === 'current')>Current</option>
                                        <option value="saving" @selected(old('account_type', 'saving') === 'saving')>Saving</option>
                                    </select>
                                </td>
                            </tr>

                            <!-- Ville et adresse -->
                            <tr>
                                <th>City</th>
                                <td>
                                    <input type="text"
                                           name="city"
                                           class="form-control input-sm"
                                           value="{{ old('city') }}"
                                           required>
                                </td>

                                <th>Address</th>
                                <td>
                                    <input type="text"
                                           name="address"
                                           class="form-control input-sm"
                                           value="{{ old('address') }}"
                                           required>
                                </td>
                            </tr>

                            <!-- Email et mot de passe -->
                            <tr>
                                <th>Email</th>
                                <td>
                                    <input type="email"
                                           name="email"
                                           class="form-control input-sm"
                                           value="{{ old('email') }}"
                                           required>
                                </td>

                                <th>Password</th>
                                <td>
                                    <input type="password"
                                           name="password"
                                           class="form-control input-sm"
                                           required>
                                </td>
                            </tr>

                            <!-- Dépôt et source de revenus -->
                            <tr>
                                <th>Deposit</th>
                                <td>
                                    <input type="number"
                                           name="balance"
                                           min="500"
                                           step="0.01"
                                           value="{{ old('balance') }}"
                                           class="form-control input-sm"
                                           required>
                                </td>

                                <th>Source of income</th>
                                <td>
                                    <input type="text"
                                           name="source_of_income"
                                           class="form-control input-sm"
                                           value="{{ old('source_of_income') }}"
                                           required>
                                </td>
                            </tr>

                            <!-- Contact et photo -->
                            <tr>
                                <th>Contact Number</th>
                                <td>
                                    <input type="text"
                                           name="phone"
                                           class="form-control input-sm"
                                           value="{{ old('phone') }}"
                                           required>
                                </td>

                                <th>Photo</th>
                                <td>
                                    <input type="file"
                                           name="image"
                                           accept="image/*"
                                           class="form-control input-sm"
                                           required>
                                </td>
                            </tr>

                            <!-- Boutons -->
                            <tr>
                                <td colspan="4">
                                    <button type="submit"
                                            name="saveAccount"
                                            class="btn btn-primary btn-sm">
                                        Save Account
                                    </button>

                                    <button type="reset"
                                            class="btn btn-secondary btn-sm">
                                        Reset
                                    </button>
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
