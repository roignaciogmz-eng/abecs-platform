@extends('layouts.app')

@section('content')

<section class="py-5">
    <div class="container">

        <h1 class="fw-bold mb-3">{{ $opportunity->title }}</h1>

        <p class="text-muted mb-4">
            {{ $opportunity->created_at->format('d M Y') }}
        </p>

        <img src="{{ asset('images/opportunities/' . ($opportunity->image ?? 'default.jpg')) }}"
             class="img-fluid rounded mb-4"
             onerror="this.src='{{ asset("images/default.jpg") }}'">

        <p>{{ $opportunity->description }}</p>

        <a href="{{ route('opportunities.index') }}" class="btn btn-secondary mt-3">
            Retour
        </a>

    </div>
</section>

@endsection