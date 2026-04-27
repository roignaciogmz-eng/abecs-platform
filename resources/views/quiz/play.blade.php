@extends('layouts.app')

@section('content')

<section class="py-5">
    <div class="container">

        <h2 class="fw-bold mb-4 text-center">{{ $quiz->title }}</h2>

        <form method="POST" action="{{ route('quiz.submit', $quiz->slug) }}">
            @csrf

            {{-- 🔥 INFOS PARTICIPANT --}}
            <div class="mb-4 p-4 border rounded shadow-sm bg-light">

                <h5 class="fw-bold mb-3">👤 Vos informations</h5>

                <div class="mb-2">
                    <input type="text"
                           name="name"
                           class="form-control"
                           placeholder="Nom & Prénom"
                           required>
                </div>

                <div>
                    <input type="email"
                           name="email"
                           class="form-control"
                           placeholder="Email"
                           required>
                </div>

            </div>

            {{-- 🔥 QUESTIONS --}}
            @foreach($questions as $question)

                <div class="mb-4 p-4 border rounded shadow-sm">

                    <h5 class="fw-bold">
                        {{ $loop->iteration }}. {{ $question->question }}
                    </h5>

                    @foreach($question->answers as $answer)

                        <div class="form-check mt-2">
                            <input type="radio"
                                   name="answers[{{ $question->id }}]"
                                   value="{{ $answer->id }}"
                                   class="form-check-input"
                                   required>

                            <label class="form-check-label">
                                {{ $answer->answer }}
                            </label>
                        </div>

                    @endforeach

                </div>

            @endforeach

            {{-- 🔥 SUBMIT --}}
            <div class="text-center">
                <button class="btn btn-primary px-5">
                    🚀 Soumettre
                </button>
            </div>

        </form>

    </div>
</section>

@endsection