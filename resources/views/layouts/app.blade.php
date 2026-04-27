<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ABECS</title>

    {{-- ✅ VITE (CSS + JS GLOBAL) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- ✅ LIBRARIES --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    {{-- FONT --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100">

{{-- ✅ NAVBAR (cachée sur dashboard si tu veux) --}}
@if (!request()->routeIs('dashboard'))
<nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top">
    <div class="container">

        <a class="navbar-brand fw-bold" href="/">ABECS</a>

        <button class="navbar-toggler" type="button" id="menuToggle">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="navbar-collapse justify-content-between d-none" id="nav">

            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Accueil</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">À propos</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('activities') }}">Activités</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('opportunities.index') }}">Opportunités</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('resources') }}">Ressources</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('formations') }}">Formations</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('jeux') }}">Jeux concours</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Contact</a></li>
            </ul>

            <div class="d-flex gap-2 align-items-center">

                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">Connexion</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Adhérer</a>

            </div>

        </div>
    </div>
</nav>
@endif

{{-- ✅ CONTENU --}}
<main class="flex-grow-1">
    @yield('content')
</main>

{{-- ✅ FOOTER caché sur dashboard --}}
@if (!request()->routeIs('dashboard'))
<section class="py-5 bg-primary text-white text-center" data-aos="zoom-in">
    <div class="container">
        <h2 class="fw-bold">Rejoignez l’ABECS dès aujourd’hui</h2>
        <p class="mb-4">Développez vos compétences et votre réseau</p>
        <a href="/admin/login" class="btn btn-light">Se connecter</a>
    </div>
</section>

<footer class="footer-premium text-white pt-5">
    <div class="container">
        <div class="row gy-4">

            <div class="col-lg-4 col-md-6">
                <h4 class="fw-bold mb-3">ABECS</h4>
                <p>Association des Experts Comptables engagée dans le développement professionnel.</p>
            </div>

            <div class="col-lg-2 col-md-6">
                <h6 class="fw-bold mb-3">Navigation</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="/">Accueil</a></li>
                    <li><a href="/about">À propos</a></li>
                    <li><a href="/activities">Activités</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6 class="fw-bold mb-3">Liens utiles</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="#">Adhérer</a></li>
                    <li><a href="/admin/login">Se connecter</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6 class="fw-bold mb-3">Contact</h6>
                <p>📍 Cotonou, Bénin</p>
                <p>📧 contact@abecs.com</p>
            </div>

        </div>

        <hr class="my-4">
        <div class="text-center pb-3">
            <small>© {{ date('Y') }} ABECS</small>
        </div>
    </div>
</footer>
@endif

{{-- ✅ SCRIPTS --}}


<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/typed.js@2.0.12"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>


<script>
/* SWIPER */
new Swiper(".mySwiper", {
    loop: true,
    autoplay: { delay: 4000 },
    pagination: { el: ".swiper-pagination", clickable: true },
});

/* AOS */
AOS.init({ duration: 1000, once: true });

/* COUNTERS */
document.querySelectorAll('.counter').forEach(counter => {
    counter.innerText = '0';
    const update = () => {
        const target = +counter.dataset.target;
        const count = +counter.innerText;
        const inc = target / 100;

        if (count < target) {
            counter.innerText = Math.ceil(count + inc);
            setTimeout(update, 20);
        } else {
            counter.innerText = target;
        }
    };
    update();
});

/* TYPED */
document.addEventListener("DOMContentLoaded", () => {
    const el = document.querySelector(".typed-container");
    if (el) {
        new Typed(el, {
            strings: [
                "Association des Experts Comptables",
                "Développez vos compétences",
                "Accédez aux meilleures opportunités"
            ],
            typeSpeed: 50,
            backSpeed: 30,
            loop: true
        });
    }
});


/* NAVBAR SCROLL FIX */
window.addEventListener("scroll", function () {
    let navbar = document.querySelector(".navbar");

    if (window.scrollY > 50) {
        navbar.classList.add("scrolled");
    } else {
        navbar.classList.remove("scrolled");
    }
});


document.addEventListener('DOMContentLoaded', function () {

    const toggle = document.getElementById('menuToggle');
    const nav = document.getElementById('nav');

    toggle.addEventListener('click', function () {
        nav.classList.toggle('d-none');
    });

    // fermer quand on clique sur un lien
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', () => {
            nav.classList.add('d-none');
        });
    });

});

document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', () => {
        const nav = document.getElementById('nav');

        if (window.bootstrap) {
            const bsCollapse = bootstrap.Collapse.getInstance(nav);
            if (bsCollapse) bsCollapse.hide();
        }
    });
});
</script>

</body>
</html>