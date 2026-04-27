@extends('layouts.app')

@section('content')

<div class="container d-flex align-items-center justify-content-center" style="min-height: 100vh;">

    <div class="card p-4 shadow" style="max-width: 450px; width:100%; border-radius:15px;">

        <!-- TITRE -->
        <div class="text-center mb-4">
            <h2 class="fw-bold">Confirmation requise</h2>
            <p class="text-muted">
                Veuillez confirmer votre mot de passe pour continuer
            </p>
        </div>

        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf

            <!-- PASSWORD -->
            <div class="mb-3">
                <label class="form-label">Mot de passe</label>
                <input type="password" name="password" class="form-control" required>

                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- BUTTON -->
            <button type="submit" class="btn btn-primary w-100">
                Confirmer
            </button>

        </form>

    </div>

</div>

@endsection