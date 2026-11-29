
@extends('layouts.admin')

@section('title', 'Send Notice - MCB Bank')

@section('content')

<!-- Début du contenu : envoi d'une notification au client -->

<div class="container">
    <div class="card w-100 text-center shadowBlue">

        <!-- Titre de la carte -->
        <div class="card-header">
            Send Notice to {{ $client->name }}
        </div>

        <div class="card-body">

            <!-- Formulaire d'envoi de notification -->
            <form method="POST" action="{{ route('admin.notices.store', $client) }}">

                @csrf

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="alert alert-success w-50 mx-auto">

                    <h5>Write notice for {{ $client->name }}</h5>

                    <!-- Contenu du message -->
                    <textarea class="form-control"
                              name="message"
                              maxlength="2000"
                              required
                              placeholder="Write your message">{{ old('message') }}</textarea>

                    <!-- Bouton d'envoi -->
                    <button type="submit"
                            name="send"
                            class="btn btn-primary btn-block btn-sm my-1">
                        Send
                    </button>

                </div>

            </form>

        </div>

        <!-- Pied de la carte -->
        <div class="card-footer text-muted">
            MCB Bank
        </div>

    </div>
</div>

<!-- Fin du contenu -->

@endsection
