
@extends('layouts.client')

@section('title', 'Account Statements - MCB Bank')

@section('content')

<div class="container">
    <div class="card w-75 mx-auto">

        <div class="card-header text-center">
            Account Transaction Statement
        </div>

        <div class="card-body">
            @forelse ($transactions as $transaction)
                @php
                    $fromIsMine = in_array((int) $transaction->from_account_id, $accountIds, true);
                    $toIsMine = in_array((int) $transaction->to_account_id, $accountIds, true);
                    $type = ucfirst($transaction->type);
                    $accountDetails = '';
                @endphp

                @if ($transaction->type === 'transfer')
                    @if ($fromIsMine && $toIsMine)
                        @php
                            $type = 'Transfer between my accounts';
                            $accountDetails = '#'.$transaction->fromAccount->account_number.' to #'.$transaction->toAccount->account_number;
                        @endphp
                    @elseif ($fromIsMine)
                        @php
                            $type = 'Outgoing transfer';
                            $accountDetails = 'To account #'.$transaction->toAccount->account_number;
                        @endphp
                    @else
                        @php
                            $type = 'Incoming transfer';
                            $accountDetails = 'From account #'.$transaction->fromAccount->account_number;
                        @endphp
                    @endif
                @elseif ($transaction->type === 'deposit')
                    @php
                        $accountDetails = 'To account #'.$transaction->toAccount->account_number;
                    @endphp
                @elseif ($transaction->type === 'withdrawal')
                    @php
                        $accountDetails = 'From account #'.$transaction->fromAccount->account_number;
                    @endphp
                @endif

                <div class="alert {{ $toIsMine && ! $fromIsMine ? 'alert-success' : ($fromIsMine && ! $toIsMine ? 'alert-secondary' : 'alert-info') }}">
                    <strong>{{ $type }}</strong>
                    - Rs.{{ number_format((float) $transaction->amount, 2) }}
                    <div>{{ $accountDetails }}</div>
                    @if ($transaction->description)
                        <div>{{ $transaction->description }}</div>
                    @endif
                    <small>{{ $transaction->created_at->format('Y-m-d H:i:s') }}</small>
                </div>
            @empty
                <div class="alert alert-light">No transactions are available for your accounts.</div>
            @endforelse

            {{ $transactions->links('pagination::bootstrap-4') }}

        </div>

        <div class="card-footer text-muted">
            MCB Bank
        </div>

    </div>
</div>

@endsection
