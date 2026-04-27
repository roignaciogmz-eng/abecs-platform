@extends('layouts.app')

@section('content')

<div class="container d-flex align-items-center justify-content-center" style="min-height: 100vh;">

    <div class="card p-4 shadow" style="max-width: 450px; width:100%; border-radius:15px;">

        <!-- TITRE -->
        <div class="text-center mb-4">
            <h2 class="fw-bold">Mot de passe oublié</h2>
            <p class="text-muted">
                Entrez votre email pour recevoir un lien de réinitialisation
            </p>
        </div>

        <!-- MESSAGE SUCCESS -->
        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <!-- EMAIL -->
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control"
                       value="{{ old('email') }}" required autofocus>

                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- BUTTON -->
            <button type="submit" class="btn btn-primary w-100">
                Envoyer le lien de réinitialisation
            </button>

        </form>

    </div>

</div>

@endsection