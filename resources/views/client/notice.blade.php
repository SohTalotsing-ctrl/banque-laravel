
@extends('layouts.client')

@section('title', 'Notifications - MCB Bank')

@section('content')

<!-- Page de consultation des notifications envoyées par la banque -->
<div class="container">
    <div class="card w-75 mx-auto">

        <div class="card-header text-center">
            Notification from Bank
        </div>

        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @forelse ($notices as $notice)
                <div class="alert {{ $notice->read_at ? 'alert-secondary' : 'alert-success' }}">
                    <strong>{{ $notice->sender->name ?? 'MCB Bank' }}</strong><br>
                    {{ $notice->message }}
                    <small class="d-block">{{ $notice->created_at->format('Y-m-d H:i:s') }}</small>

                    @if ($notice->read_at === null)
                        <form method="POST" action="{{ route('client.notices.read', $notice) }}" class="mt-2">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-secondary">Mark as read</button>
                        </form>
                    @endif
                </div>
            @empty
                <div class="alert alert-light">You have no notifications.</div>
            @endforelse

            {{ $notices->links('pagination::bootstrap-4') }}

        </div>

        <div class="card-footer text-muted">
            MCB Bank
        </div>

    </div>
</div>

@endsection
