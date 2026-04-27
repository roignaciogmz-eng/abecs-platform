@extends('layouts.app')

@section('content')

<section class="py-5">
    <div class="container text-center">

        <h1 class="fw-bold mb-4">🎉 Résultat du Quiz</h1>

        <div class="p-5 shadow rounded bg-light">

            {{-- SCORE --}}
            <h2 class="fw-bold mb-3">
                {{ $score }} / {{ $total }}
            </h2>

            {{-- POURCENTAGE --}}
            @php
                $percent = $total > 0 ? round(($score / $total) * 100) : 0;
            @endphp

            <h4 class="mb-3 text-primary">
                {{ $percent }} %
            </h4>

            {{-- MESSAGE --}}
            @if($percent == 100)
                <p class="text-success fw-bold">🔥 Parfait ! Tu maîtrises totalement 💯</p>
            @elseif($percent >= 70)
                <p class="text-success">👏 Très bon travail !</p>
            @elseif($percent >= 50)
                <p class="text-warning">👍 Pas mal, continue !</p>
            @else
                <p class="text-danger">💪 Tu peux mieux faire, réessaie !</p>
            @endif

            {{-- INFOS JOUEUR --}}
            @if(session('email'))
                <p class="text-muted mt-3">
                    Participant : {{ session('email') }}
                </p>
            @endif

            {{-- ACTIONS --}}
            <div class="mt-4 d-flex justify-content-center gap-3 flex-wrap">

                {{-- Rejouer --}}
                <a href="{{ route('quiz.show', request()->route('slug')) }}" class="btn btn-outline-primary">
                    🔄 Rejouer
                </a>

                {{-- Classement --}}
                <a href="{{ route('quiz.leaderboard', request()->route('slug')) }}" class="btn btn-dark">
                    🏆 Classement
                </a>

                {{-- Accueil --}}
                <a href="{{ route('jeux') }}" class="btn btn-secondary">
                    🏠 Accueil
                </a>

            </div>

        </div>

    </div>
</section>

@endsection