
@extends('layouts.client')

@section('title', 'Help - MCB Bank')

@section('content')

<!-- Page d'aide permettant au client d'envoyer un message -->
<div class="container">
    <div class="card w-75 mx-auto">

        <div class="card-header text-center">
            Help Card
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

            <form method="POST" action="{{ route('client.feedback.store') }}">
                @csrf

                <div class="alert alert-success w-50 mx-auto">
                    <h5>Enter your message</h5>

                    <textarea
                        class="form-control"
                        name="message"
                        maxlength="2000"
                        required
                        placeholder="Write your message">{{ old('message') }}</textarea>

                    <button
                        type="submit"
                        name="send"
                        class="btn btn-primary btn-block btn-sm my-1">
                        Send
                    </button>
                </div>
            </form>

            <br>

            <h5>Your previous messages</h5>
            @forelse ($feedbacks as $feedback)
                <div class="alert alert-light">
                    {{ $feedback->message }}
                    <small class="d-block">{{ $feedback->created_at->format('Y-m-d H:i:s') }}</small>
                </div>
            @empty
                <div class="alert alert-secondary">You have not sent any messages yet.</div>
            @endforelse

        </div>

        <div class="card-footer text-muted">
            MCB Bank
        </div>

    </div>
</div>

@endsection
