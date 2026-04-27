@extends('layouts.app')

@section('content')

<section class="py-5 bg-light">
    <div class="container">
        <h1 class="fw-bold text-center mb-5">Opportunités</h1>

        <div class="row g-4">

            @forelse($opportunities as $opportunity)
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100">

                        {{-- CONTENU --}}
                        <div class="card-body d-flex flex-column">

                            <h5 class="fw-bold">
                                {{ $opportunity->title }}
                            </h5>

                            <p class="text-muted flex-grow-1">
                                {{ \Illuminate\Support\Str::limit($opportunity->description, 100) }}
                            </p>

                            {{-- BOUTON --}}
                            <a href="{{ route('opportunities.show', $opportunity->id) }}" 
                               class="btn btn-primary btn-sm mt-2">
                                Voir plus
                            </a>

                        </div>

                    </div>
                </div>
            @empty
                <div class="text-center">
                    <p class="text-muted">Aucune opportunité disponible</p>
                </div>
            @endforelse

        </div>
    </div>
</section>

@endsection