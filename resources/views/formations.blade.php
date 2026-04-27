@extends('layouts.app')

@section('content')
@php use Illuminate\Support\Str; @endphp
<section class="py-5 bg-light">
    <div class="container">

        <div class="text-center mb-5">
            <h1 class="fw-bold">🎓 Nos Formations</h1>
            <p class="text-muted">
                Développez vos compétences avec nos formations professionnelles.
            </p>
        </div>

        <div class="row g-4">

            @foreach($formations as $formation)

                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4">

                        <div class="card-body d-flex flex-column">

                            <h5 class="fw-bold mb-2">
                                {{ $formation->title }}
                            </h5>

                            <p class="text-muted small flex-grow-1">
                                {{ Str::limit($formation->description, 100) }}
                            </p>

                            <h6 class="text-primary fw-bold mb-3">
                                {{ number_format($formation->price, 0, ',', ' ') }} FCFA
                            </h6>

                            {{-- 🔘 BOUTON INTELLIGENT --}}
                            @auth

                                @if(in_array($formation->id, $userFormations))

                                    <a href="#" class="btn btn-success w-100">
                                        🎓 Accéder à la formation
                                    </a>

                                @else

                                    <a href="{{ route('formation.pay', $formation->id) }}" 
                                       class="btn btn-primary w-100">
                                        💳 Payer maintenant
                                    </a>

                                @endif

                            @else

                                <div class="d-grid gap-2">
                                    <a href="{{ route('register') }}" class="btn btn-primary">
                                            Adhérer pour acheter
                                           </a>

                                    <a href="{{ route('login') }}" class="btn btn-outline-dark">
                                                 Se connecter
                                     </a>
                                </div>

                            @endauth

                        </div>

                    </div>
                </div>

            @endforeach

        </div>

    </div>
</section>

@endsection