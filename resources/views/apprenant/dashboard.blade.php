
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Apprenant | EduTozeur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">EduTozeur - Apprenant</a>

        <div class="d-flex align-items-center gap-3">
            <span class="text-white">{{ auth()->user()->name }}</span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-light btn-sm">
                    Déconnexion
                </button>
            </form>
        </div>
    </div>
</nav>

<div class="container py-5">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <h1 class="h3 mb-2">Bienvenue dans votre espace apprenant</h1>
    <p class="text-muted mb-4">
        Consultez vos formations et suivez vos inscriptions.
    </p>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Total inscriptions</h6>
                    <h3>{{ $totalInscriptions }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">En attente</h6>
                    <h3>{{ $inscriptionsEnAttente }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Acceptées</h6>
                    <h3>{{ $inscriptionsAcceptees }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Refusées</h6>
                    <h3>{{ $inscriptionsRefusees }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">Mes inscriptions</h4>
                <a href="{{ route('courses') }}" class="btn btn-success btn-sm">
                    Découvrir les formations
                </a>
            </div>

            @if($inscriptions->isEmpty())
                <div class="alert alert-info mb-0">
                    Vous n'êtes inscrit à aucune formation pour le moment.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Formation</th>
                                <th>Durée</th>
                                <th>Prix</th>
                                <th>Date</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($inscriptions as $inscription)
                                <tr>
                                    <td>
                                        {{ $inscription->formation?->title ?? 'Formation supprimée' }}
                                    </td>
                                    <td>
                                        {{ $inscription->formation?->duration ?? '-' }} heures
                                    </td>
                                    <td>
                                        {{ $inscription->formation?->price ?? '-' }} DT
                                    </td>
                                    <td>
                                        {{ $inscription->created_at->format('d/m/Y') }}
                                    </td>
                                    <td>
                                        @if($inscription->status === 'en_attente')
                                            <span class="badge bg-warning text-dark">En attente</span>
                                        @elseif($inscription->status === 'acceptee')
                                            <span class="badge bg-success">Acceptée</span>
                                        @elseif($inscription->status === 'refusee')
                                            <span class="badge bg-danger">Refusée</span>
                                        @else
                                            <span class="badge bg-secondary">
                                                {{ $inscription->status }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

</div>

</body>
</html>
