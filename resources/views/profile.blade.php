@extends('layouts.dashboard')

@section('content')

<div class="d-flex">

    <!-- SIDEBAR -->
    <div class="sidebar p-3">
        <h4 class="fw-bold text-white mb-4">ABECS</h4>

        <ul class="nav flex-column gap-2">
            <li>
                <a href="{{ route('dashboard') }}" class="nav-link">
                    📊 Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('profile') }}" class="nav-link active">
                    👤 Profil
                </a>
            </li>
        </ul>
    </div>

    <!-- MAIN -->
    <div class="main-content flex-grow-1">

        <div class="p-4">

            <!-- SUCCESS -->
            @if(session('success'))
                <div class="alert alert-success shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <!-- ERRORS -->
            @if ($errors->any())
                <div class="alert alert-danger shadow-sm">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card p-4 shadow-sm rounded-4 border-0">

                <h5 class="mb-4 fw-bold">👤 Mon profil</h5>

                <!-- AVATAR -->
                <div class="text-center mb-4">

                    <label for="avatarInput" style="cursor:pointer">

                        @if(auth()->user()->avatar)
                            <img 
                                id="avatarPreview"
                                src="{{ asset('storage/' . auth()->user()->avatar) }}" 
                                class="rounded-circle shadow"
                                style="width:110px;height:110px;object-fit:cover;"
                            >
                        @else
                            <div id="avatarPreview"
                                 class="d-flex align-items-center justify-content-center rounded-circle bg-primary text-white fw-bold shadow"
                                 style="width:110px;height:110px;font-size:32px;">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        @endif

                    </label>

                    <div class="mt-2 text-muted small">
                        Cliquez pour changer la photo
                    </div>
                </div>

                <!-- FORM -->
                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf

                    <input type="file" id="avatarInput" name="avatar" class="d-none" onchange="previewImage(event)">

                    <div class="row">

                        <!-- NAME -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nom complet</label>
                            <input 
                                type="text" 
                                name="name" 
                                class="form-control"
                                value="{{ old('name', auth()->user()->name) }}"
                                required
                            >
                        </div>

                        <!-- EMAIL -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input 
                                type="email" 
                                name="email" 
                                class="form-control"
                                value="{{ old('email', auth()->user()->email) }}"
                                required
                            >
                        </div>

                        <!-- PHONE -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Téléphone</label>
                            <input 
                                type="text" 
                                name="phone" 
                                class="form-control"
                                value="{{ old('phone', auth()->user()->phone) }}"
                                placeholder="+229..."
                            >
                        </div>

                        <!-- BIO -->
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Bio</label>
                            <textarea 
                                name="bio" 
                                class="form-control"
                                rows="3"
                                placeholder="Parlez un peu de vous..."
                            >{{ old('bio', auth()->user()->bio) }}</textarea>
                        </div>

                    </div>

                    <hr class="my-4">

                    <h6 class="fw-bold mb-3">🔒 Sécurité</h6>

                    <!-- PASSWORD -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nouveau mot de passe</label>
                            <input type="password" name="password" class="form-control">
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label">Confirmer le mot de passe</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>
                    </div>

                    <!-- BUTTON -->
                    <button class="btn btn-primary w-100 fw-bold py-2">
                        💾 Mettre à jour mon profil
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<!-- JS PREVIEW IMAGE -->
<script>
function previewImage(event) {
    const input = event.target;
    const preview = document.getElementById('avatarPreview');

    if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function(e) {
            if (preview.tagName === 'IMG') {
                preview.src = e.target.result;
            } else {
                preview.innerHTML = '';
                preview.style.backgroundImage = `url(${e.target.result})`;
                preview.style.backgroundSize = 'cover';
                preview.style.backgroundPosition = 'center';
            }
        };

        reader.readAsDataURL(input.files[0]);
    }
}
</script>

@endsection