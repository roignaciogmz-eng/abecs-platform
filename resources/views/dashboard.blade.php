@extends('layouts.dashboard')

@section('content')

<div class="container">

    <!-- 👋 HEADER -->
    <div class="mb-4">
        <h3 class="fw-bold">👋 Bonjour {{ auth()->user()->name }}</h3>
        <p class="text-muted">Voici votre activité sur la plateforme</p>
    </div>

    <!-- 📊 STATS -->
    <div class="row g-4 mb-4">

        <div class="col-md-3">
            <div class="card p-3 text-center shadow-sm border-0">
                <h6>🎓 Formations</h6>
                <h2>{{ $formationsCount }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 text-center shadow-sm border-0">
                <h6>🎮 Quiz joués</h6>
                <h2>{{ $quizCount }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 text-center shadow-sm border-0">
                <h6>📅 Événements</h6>
                <h2>{{ $eventsCount }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 text-center shadow-sm border-0">
                <h6>🚀 Opportunités</h6>
                <h2>{{ $opportunitiesCount }}</h2>
            </div>
        </div>

    </div>

    <!-- 🎓 PROGRESSION FORMATIONS -->
    <div class="card p-4 shadow-sm border-0 mb-4">
        <h5 class="fw-bold mb-3">🎓 Mes formations</h5>

        @forelse(auth()->user()->formations as $formation)

            @php
                $progress = $formation->pivot->progress ?? 0;
            @endphp

            <div class="mb-3">
                <div class="d-flex justify-content-between">
                    <strong>{{ $formation->title }}</strong>
                    <span>{{ $progress }}%</span>
                </div>

                <div class="progress mt-2" style="height: 8px;">
                    <div class="progress-bar"
                        style="width: {{ $progress }}%;
                               background-color: {{ $progress < 50 ? '#dc3545' : ($progress < 80 ? '#ffc107' : '#28a745') }}">
                    </div>
                </div>
            </div>

        @empty
            <p class="text-muted">Aucune formation pour le moment</p>
        @endforelse
    </div>

    <!-- ⚡ ACTIONS RAPIDES -->
    <div class="card p-4 shadow-sm border-0 mb-4">
        <h5 class="fw-bold mb-3">⚡ Actions rapides</h5>

        <div class="d-flex flex-wrap gap-3">
            <a href="{{ route('jeux') }}" class="btn btn-primary">
                🎮 Faire un quiz
            </a>

            <a href="{{ route('formations') }}" class="btn btn-outline-primary">
                🎓 Voir formations
            </a>

            <a href="{{ route('activities') }}" class="btn btn-outline-dark">
                📅 Voir événements
            </a>

            <a href="{{ route('opportunities.index') }}" class="btn btn-outline-success">
                🚀 Opportunités
            </a>
        </div>
    </div>

    <!-- 🕒 ACTIVITÉ RÉCENTE -->
    <div class="card p-4 shadow-sm border-0">
        <h5 class="fw-bold mb-3">🕒 Activité récente</h5>

        <ul class="list-group list-group-flush">

            @forelse($recentActivities as $activity)
                <li class="list-group-item">
                    {{ $activity }}
                </li>
            @empty
                <li class="list-group-item text-muted">
                    Aucune activité récente
                </li>
            @endforelse

        </ul>
    </div>

</div>

@endsection