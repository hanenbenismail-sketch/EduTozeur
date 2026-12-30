
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nos formations | EduTozeur</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fa;
            font-family: Arial, sans-serif;
        }

        .hero {
            background: linear-gradient(135deg, #087f5b, #20c997);
            color: white;
            padding: 55px 0;
        }

        .formation-card {
            border: 0;
            border-radius: 14px;
            overflow: hidden;
            transition: transform .2s, box-shadow .2s;
        }

        .formation-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0,0,0,.10);
        }

        .formation-image {
            height: 190px;
            width: 100%;
            object-fit: cover;
            background: #e9ecef;
        }

        .price {
            color: #087f5b;
            font-size: 1.25rem;
            font-weight: 700;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            EduTozeur
        </a>

        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="{{ route('home') }}">Accueil</a>
            <a class="nav-link active" href="{{ route('courses') }}">Formations</a>
            <a class="nav-link" href="{{ route('team') }}">&#201;quipe</a>
            <a class="nav-link" href="{{ route('contact') }}">Contact</a>

            @guest
                <a class="nav-link" href="{{ route('login') }}">Connexion</a>
            @else
                <a class="nav-link" href="{{ route(auth()->user()->dashboardRoute()) }}">
                    Mon espace
                </a>
            @endguest
        </div>
    </div>
</nav>

<header class="hero text-center">
    <div class="container">
        <h1 class="display-5 fw-bold">D&#233;couvrez nos formations</h1>
        <p class="lead mb-0">
            D&#233;veloppez vos comp&#233;tences avec EduTozeur.
        </p>
    </div>
</header>

<main class="container py-5">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Nos formations</h2>
            <p class="text-muted mb-0">
                Choisissez la formation qui correspond &#224; vos objectifs.
            </p>
        </div>

        <span class="badge bg-success fs-6">
            {{ $formations->count() }} formations
        </span>
    </div>

    <div class="row g-4">

        @forelse($formations as $formation)

            <div class="col-md-6 col-lg-4">

                <div class="card formation-card shadow-sm h-100">

                    @if($formation->image)
                        <img
                            src="{{ asset('storage/' . $formation->image) }}"
                            class="formation-image"
                            alt="{{ $formation->title }}"
                        >
                    @else
                        <div class="formation-image d-flex align-items-center justify-content-center">
                            <span class="text-muted">EduTozeur</span>
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column">

                        <h5 class="card-title fw-bold">
                            {{ $formation->title }}
                        </h5>

                        <p class="text-muted small">
                            {{ Str::limit($formation->description, 120) }}
                        </p>

                        <p class="mb-2">
                            <strong>Formateur :</strong>
                            {{ $formation->formateur?->name ?? 'Non assign&#233;' }}
                        </p>

                        <p class="mb-2">
                            <strong>Dur&#233;e :</strong>
                            {{ $formation->duration }} heures
                        </p>

                        <div class="mt-auto">

                            <p class="price mb-3">
                                {{ number_format($formation->price, 2) }} DT
                            </p>

                            @auth
                                @if(auth()->user()->isApprenant())

                                    <form method="POST"
                                          action="{{ route('apprenant.inscriptions.store', $formation->id) }}">
                                        @csrf

                                        <button type="submit" class="btn btn-success w-100">
                                            S'inscrire
                                        </button>
                                    </form>

                                @else

                                    <button class="btn btn-outline-secondary w-100" disabled>
                                        R&#233;serv&#233; aux apprenants
                                    </button>

                                @endif
                            @else

                                <a href="{{ route('login') }}"
                                   class="btn btn-success w-100">
                                    Connectez-vous pour vous inscrire
                                </a>

                            @endauth

                        </div>
                    </div>
                </div>
            </div>

        @empty

            <div class="col-12">
                <div class="alert alert-info text-center py-4">
                    Aucune formation disponible pour le moment.
                </div>
            </div>

        @endforelse

    </div>
</main>

<footer class="bg-dark text-white text-center py-3">
    <p class="mb-0">
        &#169; {{ date('Y') }} EduTozeur. Tous droits r&#233;serv&#233;s.
    </p>
</footer>

</body>
</html>
