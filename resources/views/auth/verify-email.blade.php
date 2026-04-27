@extends('layouts.app')

@section('content')

<div class="container d-flex align-items-center justify-content-center" style="min-height: 100vh;">

    <div class="card p-4 shadow" style="max-width: 500px; width:100%; border-radius:15px;">

        <!-- TITRE -->
        <div class="text-center mb-4">
            <h2 class="fw-bold">Vérification de votre email</h2>
            <p class="text-muted">
                Avant de continuer, veuillez vérifier votre adresse email
            </p>
        </div>

        <!-- MESSAGE -->
        <div class="mb-3 text-muted text-center">
            Un lien de vérification vous a été envoyé.  
            Vérifiez votre boîte mail et cliquez dessus.
        </div>

        <!-- SUCCESS MESSAGE -->
        @if (session('status') == 'verification-link-sent')
            <div class="alert alert-success text-center">
                Un nouveau lien de vérification a été envoyé.
            </div>
        @endif

        <!-- ACTIONS -->
        <div class="d-flex flex-column gap-3 mt-3">

            <!-- RESEND -->
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn btn-primary w-100">
                    Renvoyer le lien de vérification
                </button>
            </form>

            <!-- LOGOUT -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-danger w-100">
                    Se déconnecter
                </button>
            </form>

        </div>

    </div>

</div>

@endsection