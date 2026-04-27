@extends('layouts.app')

@section('content')

{{-- 🔵 SECTION HERO --}}
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-6">
                <h1 class="fw-bold mb-4">À propos de l’ABECS</h1>
                <p class="text-muted">
                    L’Association Béninoise des Experts Comptables Stagiaires et Diplômés (ABECS)
                    œuvre pour le développement professionnel, l’excellence et l’innovation
                    dans le domaine de la comptabilité au Bénin.
                </p>
                <p class="text-muted">
                    Nous accompagnons nos membres à travers des formations, des opportunités
                    et un réseau solide favorisant l’insertion et la progression professionnelle.
                </p>
            </div>

            <div class="col-lg-6">
                <img src="{{ asset('images/about.jpg') }}" class="img-fluid rounded shadow">
            </div>

        </div>
    </div>
</section>

{{-- 🟢 MOT DU PRÉSIDENT --}}
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-md-4 text-center mb-4 mb-md-0">
                <img src="{{ asset('images/president.jpg') }}" class="img-fluid rounded shadow" alt="Président">
            </div>

            <div class="col-md-8">
                <h2 class="fw-bold">Mot du Président</h2>
                <h5 class="text-primary">Nom Prénom</h5>
                <p class="text-muted">
                    Chers membres et partenaires,
                    <br><br>
                    L’ABECS s’engage à accompagner les stagiaires et diplômés en comptabilité
                    vers l’excellence professionnelle. Notre objectif est de créer un cadre
                    d’échange, de formation et de collaboration pour renforcer les compétences
                    et favoriser l’insertion professionnelle.
                    <br><br>
                    Ensemble, nous construisons un réseau fort et dynamique au service du développement
                    de la profession comptable au Bénin.
                </p>
            </div>

        </div>
    </div>
</section>

{{-- 🔵 PRÉSENTATION --}}
<section class="py-5">
    <div class="container text-center">

        <h2 class="fw-bold mb-4">Notre Association</h2>

        <p class="text-muted mx-auto" style="max-width: 800px;">
            L’ABECS est une organisation qui regroupe les stagiaires et diplômés en comptabilité
            supérieure au Bénin. Elle vise à promouvoir l’excellence, faciliter l’insertion
            professionnelle et renforcer les compétences techniques et relationnelles de ses membres.
        </p>

        <div class="row mt-5">

            <div class="col-md-4">
                <h5 class="fw-bold">🎯 Mission</h5>
                <p class="text-muted">Former, encadrer et accompagner les futurs experts comptables.</p>
            </div>

            <div class="col-md-4">
                <h5 class="fw-bold">👁 Vision</h5>
                <p class="text-muted">Créer un réseau professionnel fort et influent au Bénin.</p>
            </div>

            <div class="col-md-4">
                <h5 class="fw-bold">💡 Valeurs</h5>
                <p class="text-muted">Excellence, intégrité, solidarité et innovation.</p>
            </div>

        </div>

    </div>
</section>

{{-- 🟣 BUREAU ACTUEL --}}
@php
$actuels = [
    ['name' => 'Nom Prénom', 'role' => 'Président', 'image' => 'membre1.jpg'],
    ['name' => 'Nom Prénom', 'role' => 'Vice-Président', 'image' => 'membre2.jpg'],
    ['name' => 'Nom Prénom', 'role' => 'Secrétaire Général', 'image' => 'membre3.jpg'],
    ['name' => 'Nom Prénom', 'role' => 'Secrétaire Adjoint', 'image' => 'membre4.jpg'],
    ['name' => 'Nom Prénom', 'role' => 'Trésorier Général', 'image' => 'membre5.jpg'],
    ['name' => 'Nom Prénom', 'role' => 'Trésorier Adjoint', 'image' => 'membre6.jpg'],
    ['name' => 'Nom Prénom', 'role' => 'Responsable Communication', 'image' => 'membre7.jpg'],
    ['name' => 'Nom Prénom', 'role' => 'Responsable Formation', 'image' => 'membre8.jpg'],
    ['name' => 'Nom Prénom', 'role' => 'Responsable Partenariats', 'image' => 'membre9.jpg'],
    ['name' => 'Nom Prénom', 'role' => 'Chargé des Activités', 'image' => 'membre10.jpg'],
];
@endphp

<section class="py-5 bg-light">
    <div class="container">

        <h2 class="fw-bold text-center mb-5">Bureau Actuel</h2>

        <div class="row g-4">

            @foreach ($actuels as $member)
            <div class="col-lg-3 col-md-4 col-sm-6 text-center">
                <div class="card border-0 shadow-sm h-100 p-3 position-relative">

                    <span class="badge bg-success position-absolute top-0 end-0 m-2">
                        Actuel
                    </span>

                    <img src="{{ asset('images/membres/' . $member['image']) }}"
                         class="rounded-circle mx-auto mb-3"
                         width="100" height="100"
                         style="object-fit: cover;"
                         onerror="this.onerror=null;this.src='{{ asset('images/default.jpg') }}';"

                    <h6 class="fw-bold mb-0">{{ $member['name'] }}</h6>
                    <small class="text-muted">{{ $member['role'] }}</small>

                </div>
            </div>
            @endforeach

        </div>

    </div>
</section>

{{-- ⚪ ANCIENS MEMBRES --}}
@php
$anciens = [
    ['name' => 'Nom Prénom', 'role' => 'Ancien Président', 'image' => 'ancien1.jpg'],
    ['name' => 'Nom Prénom', 'role' => 'Ancien Vice-Président', 'image' => 'ancien2.jpg'],
    ['name' => 'Nom Prénom', 'role' => 'Ancien Secrétaire', 'image' => 'ancien3.jpg'],
    ['name' => 'Nom Prénom', 'role' => 'Ancien Trésorier', 'image' => 'ancien4.jpg'],
    ['name' => 'Nom Prénom', 'role' => 'Ancien Responsable', 'image' => 'ancien5.jpg'],
    ['name' => 'Nom Prénom', 'role' => 'Ancien Membre', 'image' => 'ancien6.jpg'],
    ['name' => 'Nom Prénom', 'role' => 'Ancien Membre', 'image' => 'ancien7.jpg'],
];
@endphp

<section class="py-5">
    <div class="container">

        <h2 class="fw-bold text-center mb-5">Anciens Membres</h2>

        <div class="row g-4">

            @foreach ($anciens as $member)
            <div class="col-lg-3 col-md-4 col-sm-6 text-center">
                <div class="card border-0 shadow-sm h-100 p-3 position-relative">

                    <span class="badge bg-secondary position-absolute top-0 end-0 m-2">
                        Ancien
                    </span>

                    <img src="{{ asset('images/membres/' . $member['image']) }}"
                         class="rounded-circle mx-auto mb-3"
                         width="100" height="100"
                         style="object-fit: cover; opacity: 0.7;"
                         onerror="this.src='{{ asset('images/default.jpg') }}'">

                    <h6 class="fw-bold mb-0">{{ $member['name'] }}</h6>
                    <small class="text-muted">{{ $member['role'] }}</small>

                </div>
            </div>
            @endforeach

        </div>

    </div>
</section>

@endsection