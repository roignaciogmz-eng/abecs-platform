@extends('layouts.app')

@section('content')

{{-- 🔵 HERO --}}
<section class="py-5 bg-light">
    <div class="container text-center">
        <h1 class="fw-bold mb-3">Nos Activités</h1>
        <p class="text-muted mx-auto" style="max-width: 700px;">
            L’ABECS organise régulièrement des activités pour renforcer les compétences
            de ses membres et favoriser leur insertion professionnelle.
        </p>
    </div>
</section>

{{-- 🟣 LISTE DES ACTIVITÉS --}}
@php
$activities = [
    [
        'title' => 'Formation en audit comptable',
        'desc' => 'Une formation intensive pour maîtriser les techniques d’audit.',
        'image' => 'act1.jpg',
        'date' => '15 Mars 2026'
    ],
    [
        'title' => 'Conférence sur la fiscalité',
        'desc' => 'Échanges avec des experts sur les réformes fiscales au Bénin.',
        'image' => 'act2.jpg',
        'date' => '02 Avril 2026'
    ],
    [
        'title' => 'Atelier CV & insertion professionnelle',
        'desc' => 'Aide à la rédaction de CV et préparation aux entretiens.',
        'image' => 'act3.jpg',
        'date' => '20 Avril 2026'
    ],
    [
        'title' => 'Séminaire en gestion financière',
        'desc' => 'Approfondissement des compétences en gestion et finance.',
        'image' => 'act4.jpg',
        'date' => '10 Mai 2026'
    ],
    [
        'title' => 'Rencontre networking',
        'desc' => 'Connexion entre membres et professionnels du secteur.',
        'image' => 'act5.jpg',
        'date' => '25 Mai 2026'
    ],
    [
        'title' => 'Formation Excel avancé',
        'desc' => 'Maîtrise des outils Excel pour la comptabilité.',
        'image' => 'act6.jpg',
        'date' => '05 Juin 2026'
    ],
];
@endphp

<section class="py-5">
    <div class="container">

        <div class="row g-4">

            @foreach ($activities as $activity)
            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow-sm h-100">

                    <img src="{{ asset('images/activites/' . $activity['image']) }}"
                         class="card-img-top"
                         style="height: 220px; object-fit: cover;"
                         onerror="this.src='{{ asset('images/default.jpg') }}'">

                    <div class="card-body">

                        <small class="text-muted">{{ $activity['date'] }}</small>

                        <h5 class="fw-bold mt-2">{{ $activity['title'] }}</h5>

                        <p class="text-muted">
                            {{ $activity['desc'] }}
                        </p>

                    </div>

                </div>
            </div>
            @endforeach

        </div>

    </div>
</section>

@endsection