@extends('layouts.app')

@section('content')

{{-- 🔵 HERO --}}
<section class="py-5 bg-light">
    <div class="container text-center">
        <h1 class="fw-bold mb-3">Contact</h1>
        <p class="text-muted">Nous sommes à votre écoute pour toute demande</p>
    </div>
</section>

<section class="py-5">
    <div class="container">

        <div class="row g-4">

            {{-- 🟣 INFOS --}}
            <div class="col-lg-5">
                <div class="p-4 bg-light rounded shadow-sm h-100">

                    <h5 class="fw-bold mb-4">Nous contacter</h5>

                    <p class="mb-2">📍 <strong>Cotonou, Bénin</strong></p>
                    <p class="mb-2">📧 contact@abecs.com</p>
                    <p class="mb-2">📞 +229 XX XX XX XX</p>

                    <hr>

                    <p class="text-muted">
                        L’ABECS est disponible pour répondre à toutes vos préoccupations,
                        collaborations ou demandes d’informations.
                    </p>

                </div>
            </div>

            {{-- 🔵 FORMULAIRE --}}
            <div class="col-lg-7">
                <div class="p-4 shadow-sm rounded">

                    {{-- MESSAGE SUCCESS --}}
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- ERREURS --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.send') }}">
                        @csrf

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <input type="text" name="name"
                                       value="{{ old('name') }}"
                                       class="form-control"
                                       placeholder="Votre nom" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <input type="email" name="email"
                                       value="{{ old('email') }}"
                                       class="form-control"
                                       placeholder="Votre email" required>
                            </div>

                        </div>

                        <div class="mb-3">
                            <input type="text" name="subject"
                                   value="{{ old('subject') }}"
                                   class="form-control"
                                   placeholder="Sujet">
                        </div>

                        <div class="mb-3">
                            <textarea name="message" rows="5"
                                      class="form-control"
                                      placeholder="Votre message"
                                      required>{{ old('message') }}</textarea>
                        </div>

                        <button class="btn btn-primary w-100">
                            Envoyer le message
                        </button>

                    </form>

                </div>
            </div>

        </div>

    </div>
</section>

@endsection