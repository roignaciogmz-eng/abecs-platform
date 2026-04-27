@extends('layouts.app')

@section('content')

<div class="container py-5" style="max-width: 500px;">
    {{-- 🔥 HEADER (EN DEHORS DE LA CARD) --}}
    <div class="text-center mb-4">

        <span class="badge bg-primary px-3 py-2 mb-3 rounded-pill">
            ABECS
        </span>

        <h2 class="fw-bold">
            Accédez à votre espace 🚀
        </h2>

        <p class="text-muted">
            Gérez vos opportunités, ressources et activités facilement
        </p>

    </div>

    <div class="card shadow-lg border-0 p-4 rounded-4">

    <h2 class="text-center fw-bold mb-4">Inscription</h2>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
            <x-input-label for="name" :value="'Nom'" />
            <x-text-input id="name" class="form-control" type="text" name="name" required />
            <x-input-error :messages="$errors->get('name')" class="text-danger" />
        </div>

        <div class="mb-3">
            <x-input-label for="email" :value="'Email'" />
            <x-text-input id="email" class="form-control" type="email" name="email" required />
            <x-input-error :messages="$errors->get('email')" class="text-danger" />
        </div>

        <div class="mb-3">
            <x-input-label for="password" :value="'Mot de passe'" />
            <x-text-input id="password" class="form-control" type="password" name="password" required />
            <x-input-error :messages="$errors->get('password')" class="text-danger" />
        </div>

        <div class="mb-3">
            <x-input-label for="password_confirmation" :value="'Confirmer'" />
            <x-text-input class="form-control" type="password" name="password_confirmation" required />
        </div>

        <button class="btn btn-primary w-100">
            S'inscrire
        </button>

    </form>

    </div>

</div>

@endsection