@extends('layouts.app')

@section('content')

@php use Illuminate\Support\Str; @endphp

{{-- 🔵 HERO --}}
<section class="py-5 bg-light">
    <div class="container text-center">
        <h1 class="fw-bold mb-3">Ressources</h1>
        <p class="text-muted">
            Accédez à des documents utiles pour votre développement professionnel
        </p>
    </div>
</section>

{{-- 🟣 LISTE --}}
<section class="py-5">
    <div class="container">

        <div class="row g-4">

            @forelse($resources as $resource)
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100">

                        <div class="card-body d-flex flex-column">

                            {{-- TITRE --}}
                            <h5 class="fw-bold">
                                {{ $resource->title }}
                            </h5>

                            {{-- DESCRIPTION --}}
                            <p class="text-muted flex-grow-1">
                                {{ Str::limit($resource->description, 100) }}
                            </p>

                            {{-- BOUTON --}}
                            @if($resource->file)
                                <a href="{{ asset('storage/' . $resource->file) }}"
                                   class="btn btn-primary btn-sm mt-2"
                                   target="_blank">
                                    📥 Télécharger
                                </a>
                            @else
                                <button class="btn btn-secondary btn-sm mt-2" disabled>
                                    Fichier indisponible
                                </button>
                            @endif

                        </div>

                    </div>
                </div>
            @empty
                <div class="text-center">
                    <p class="text-muted">Aucune ressource disponible</p>
                </div>
            @endforelse

        </div>

    </div>
</section>

@endsection