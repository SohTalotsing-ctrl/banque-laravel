
@extends('layouts.admin')

@section('title', 'Feedback - MCB Bank')

@section('content')

<!-- Début du contenu : messages envoyés par les clients -->

<div class="container">
    <div class="card w-100 text-center shadowBlue">

        <!-- En-tête de la carte -->
        <div class="card-header">
            Feedback from Account Holder
        </div>

        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <table class="table table-bordered table-sm bg-dark text-white">

                <thead>
                    <tr>
                        <th scope="col">From</th>
                        <th scope="col">Account No.</th>
                        <th scope="col">Contact</th>
                        <th scope="col">Message</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($feedbacks as $feedback)
                        <tr>
                            <td>{{ $feedback->user->name }}</td>
                            <td>{{ $feedback->user->bankAccounts->pluck('account_number')->join(', ') ?: '-' }}</td>
                            <td>{{ $feedback->user->customerProfile->phone ?? '-' }}</td>
                            <td>
                                {{ $feedback->message }}
                                <small class="d-block">{{ $feedback->created_at->format('Y-m-d H:i:s') }}</small>
                            </td>
                            <td>
                                <form method="POST"
                                      action="{{ route('admin.feedback.destroy', $feedback) }}"
                                      onsubmit="return confirm('Delete this feedback?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            title="Delete this message">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">No feedback messages have been received.</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
            {{ $feedbacks->links('pagination::bootstrap-4') }}
        </div>

        <!-- Pied de la carte -->
        <div class="card-footer text-muted">
            MCB Bank
        </div>

    </div>
</div>

<!-- Fin du contenu -->

@endsection
