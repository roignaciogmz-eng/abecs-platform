@extends('layouts.app')

@section('content')

<div class="container d-flex align-items-center justify-content-center" style="min-height: 100vh;">

    <div class="card auth-card p-4" style="max-width: 450px; width:100%; border-radius:15px;">

    <div class="text-center mb-4">
          <h2 class="fw-bold">Connexion</h2>
          <p class="text-muted">Accède à ton espace sécurisé</p>
      </div>

    <div class="card auth-card p-4" style="max-width: 450px; width:100%; border-radius:15px;">

        {{-- 👇 FORMULAIRE BREEZE (intact) --}}
        
       <form method="POST" action="{{ route('login') }}">
    @csrf

    <!-- Email -->
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required autofocus>
    </div>

    <!-- Password -->
    <div class="mb-3">
        <label class="form-label">Mot de passe</label>
        <input type="password" name="password" class="form-control" required>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('password.request') }}">Mot de passe oublié ?</a>
    </div>

    <button type="submit" class="btn btn-primary w-100">
        Connexion
    </button>
     </form>

    </div>

    </div>

</div>

@endsection