
@extends('layouts.client')

@section('title', 'Transfert de fonds - MCB Bank')

@section('content')

<div class="container">
    <div class="card w-75 mx-auto">

        <div class="card-header text-center">
            Funds Transfer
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

            @if ($accounts->isEmpty())
                <div class="alert alert-info">
                    You need a bank account before you can make a transfer.
                </div>
            @else
                <form method="POST" action="{{ route('client.transfer.store') }}">
                    @csrf

                    <div class="alert alert-success w-75 mx-auto">
                        <h5>New Transfer</h5>

                        <div class="form-group">
                            <label for="sender_account_id">Transfer from</label>
                            <select id="sender_account_id" name="sender_account_id" class="form-control" required>
                                @foreach ($accounts as $account)
                                    <option value="{{ $account->id }}"
                                        @selected((string) old('sender_account_id') === (string) $account->id)>
                                        {{ $account->account_number }} - {{ ucfirst($account->account_type) }}
                                        - Rs.{{ number_format((float) $account->balance, 2) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="receiver_account_number">Receiver account number</label>
                            <input id="receiver_account_number" type="text" name="receiver_account_number"
                                   class="form-control" value="{{ old('receiver_account_number') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="amount">Amount</label>
                            <input id="amount" type="number" name="amount" min="0.01" step="0.01"
                                   class="form-control" value="{{ old('amount') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="description">Description (optional)</label>
                            <input id="description" type="text" name="description"
                                   class="form-control" value="{{ old('description') }}" maxlength="255">
                        </div>

                        <button type="submit" class="btn btn-primary btn-block btn-sm my-1">
                            Send Transfer
                        </button>
                    </div>
                </form>
            @endif

            <br>

            <h5>Transfer History</h5>
            @forelse ($transfers as $transfer)
                @php
                    $fromIsMine = in_array((int) $transfer->from_account_id, $accountIds, true);
                    $toIsMine = in_array((int) $transfer->to_account_id, $accountIds, true);
                @endphp
                <div class="alert {{ $fromIsMine && $toIsMine ? 'alert-info' : ($fromIsMine ? 'alert-secondary' : 'alert-success') }}">
                    @if ($fromIsMine && $toIsMine)
                        Transfer between your accounts
                    @elseif ($fromIsMine)
                        Transfer sent to account #{{ $transfer->toAccount->account_number }}
                    @else
                        Transfer received from account #{{ $transfer->fromAccount->account_number }}
                    @endif
                    - Rs.{{ number_format((float) $transfer->amount, 2) }}
                    <small class="d-block">{{ $transfer->created_at->format('Y-m-d H:i:s') }}</small>
                </div>
            @empty
                <div class="alert alert-light">No transfers have been made yet.</div>
            @endforelse

            <a href="{{ route('client.statements') }}">View full account statement</a>

        </div>

        <div class="card-footer text-muted">
            MCB Bank
        </div>

    </div>
</div>

@endsection
