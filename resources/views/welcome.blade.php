@extends('layouts.app')

@section('content')

@php
    $slides = [
        [
            'title' => 'ABECS',
            'subtitle' => '',
            'image' => asset('images/slide1.jpg'),
            'buttons' => [
                ['text' => 'Se connecter', 'link' => '/admin/login', 'class' => 'btn-primary'],
                ['text' => 'Adhérer', 'link' => '#', 'class' => 'btn-outline-light']
            ]
        ],
        [
            'title' => 'Opportunités',
            'subtitle' => 'Développez votre carrière',
            'image' => asset('images/slide2.jpg'),
            'buttons' => [
                ['text' => "S'inscrire", 'link' => '/admin/login', 'class' => 'btn-primary'],
                ['text' => 'Adhérer', 'link' => '#', 'class' => 'btn-outline-light']
            ]
        ],
        [
            'title' => 'Formations',
            'subtitle' => 'Renforcez vos compétences',
            'image' => asset('images/slide3.jpg'),
            'buttons' => [
                ['text' => 'Se connecter', 'link' => '/admin/login', 'class' => 'btn-primary'],
                ['text' => 'Voir les formations', 'link' => '#', 'class' => 'btn-outline-light']
            ]
        ]
    ];
@endphp

<!-- HERO -->
<section class="hero-slider">
    <div class="swiper mySwiper">
        <div class="swiper-wrapper">

            @foreach($slides as $slide)
                <div class="swiper-slide"
                     style="background-image: url({{ $slide['image'] }})">

                    <div class="overlay"></div>

                    <div class="hero-content">
                        <h1 class="hero-title">{{ $slide['title'] }}</h1>

                        @if($loop->first)
                            <p class="hero-subtitle typed-container"></p>
                        @else
                            <p class="hero-subtitle">{{ $slide['subtitle'] }}</p>
                        @endif

                        <div class="hero-buttons">
                            @foreach($slide['buttons'] as $btn)
                                <a href="{{ $btn['link'] }}" class="btn {{ $btn['class'] }}">
                                    {{ $btn['text'] }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                </div>
            @endforeach

        </div>

        <div class="swiper-pagination"></div>
    </div>

    <div class="scroll-indicator"></div>
</section>

<!-- DOMAINES -->
<section class="py-5">
    <div class="container text-center">
        <h2 class="fw-bold mb-5" data-aos="fade-up">Nos domaines d’intervention</h2>

        <div class="row">
            @foreach([
                ['📊','Audit & Conseil'],
                ['💼','Comptabilité'],
                ['📈','Fiscalité'],
                ['🤝','Accompagnement']
            ] as $index => $domain)

            <div class="col-md-3 mb-4" data-aos="zoom-in" data-aos-delay="{{ $index * 100 }}">
                <div class="domain-box p-4 h-100">
                    <div class="icon mb-3">{{ $domain[0] }}</div>
                    <h6 class="fw-bold">{{ $domain[1] }}</h6>
                </div>
            </div>

            @endforeach
        </div>
    </div>
</section>

<!-- A PROPOS -->
<section class="about-section py-5">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="fw-bold">À propos de l’ABECS</h2>
            <p class="text-muted">Une organisation au service des experts comptables</p>
        </div>

        <div class="row align-items-center">
            <div class="col-md-6" data-aos="fade-right">
                <img src="{{ asset('images/slide1.jpg') }}" class="img-fluid rounded shadow" alt="">
            </div>

            <div class="col-md-6" data-aos="fade-left">
                <h4 class="fw-bold mb-3">Qui sommes-nous ?</h4>
                <p class="text-muted">
                    L’ABECS accompagne ses membres avec formations, opportunités et événements professionnels.
                </p>

                <a href="#" class="btn btn-primary mt-3">En savoir plus</a>
            </div>
        </div>
    </div>
</section>

<!-- STATS -->
<section class="stats-section text-center">
    <div class="container">
        <h2 class="fw-bold mb-4">Notre impact</h2>

        <div class="row">
            @foreach([
                ['500','Membres'],
                ['120','Formations'],
                ['80','Événements'],
                ['300','Opportunités']
            ] as $stat)

            <div class="col-md-3 mb-4">
                <h2 class="counter" data-target="{{ $stat[0] }}">0</h2>
                <p>{{ $stat[1] }}</p>
            </div>

            @endforeach
        </div>
    </div>
</section>

<!-- OPPORTUNITÉS -->
<section class="py-5">
    <div class="container">
        <h2 class="fw-bold text-center mb-5">Opportunités</h2>

        <div class="row">
            @forelse($opportunities as $opportunity)
                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm p-3 h-100">
                        <h6 class="fw-bold">{{ $opportunity->title }}</h6>
                        <p class="text-muted">
                            {{ Str::limit($opportunity->description, 80) }}
                        </p>
                    </div>
                </div>
            @empty
                <p class="text-center text-muted">Aucune opportunité disponible</p>
            @endforelse
        </div>
    </div>
</section>

<!-- RESSOURCES -->
<section class="py-5 text-center">
    <div class="container">
        <h2 class="fw-bold mb-5">Ressources</h2>

        <div class="row">
            @forelse($resources as $resource)
                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm p-3 h-100">
                        <h6 class="fw-bold">{{ $resource->title }}</h6>

                        <a href="{{ asset('storage/' . $resource->file) }}"
                           class="btn btn-outline-primary btn-sm mt-2">
                            Télécharger
                        </a>
                    </div>
                </div>
            @empty
                <p class="text-muted">Aucune ressource</p>
            @endforelse
        </div>
    </div>
</section>

@endsection