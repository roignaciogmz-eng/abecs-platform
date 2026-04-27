@extends('layouts.app')

@section('content')

<section class="py-5 bg-light">
    <div class="container">

        <div class="text-center mb-5">
            <h1 class="fw-bold">🎮 Jeux & Concours</h1>
            <p class="text-muted">
                Testez vos connaissances et gagnez des récompenses 🎁
            </p>
        </div>

        <div class="row g-4 justify-content-center">

            @forelse($quizzes as $quiz)

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100">

                        <div class="card-body text-center d-flex flex-column">

                            <h5 class="fw-bold mb-3">
                                📊 {{ $quiz->title }}
                            </h5>

                            <p class="text-muted small flex-grow-1">
                                {{ $quiz->description ?? 'Testez vos connaissances avec ce quiz.' }}
                            </p>

                            {{-- 🔥 BOUTON PRO AVEC SLUG --}}
                            <a href="{{ route('quiz.show', $quiz->slug) }}" class="btn btn-primary w-100">
                                🚀 Participer
                            </a>

                        </div>

                    </div>
                </div>

            @empty

                <div class="col-12 text-center">
                    <p class="text-muted">Aucun quiz disponible pour le moment.</p>
                </div>

            @endforelse

        </div>

    </div>
</section>

@endsection