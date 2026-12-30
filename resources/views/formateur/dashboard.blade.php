<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Formateur | EduTozeur</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
        }

        .navbar {
            background: #1d3557;
        }

        .stat-card {
            border: none;
            border-radius: 12px;
            transition: transform .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
        }

        .stat-number {
            font-size: 30px;
            font-weight: 700;
            color: #1d3557;
        }

        .section-card {
            border: none;
            border-radius: 12px;
        }

        .table th {
            background: #f1f4f9;
            color: #344767;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">
            EduTozeur - Formateur
        </a>

        <div class="d-flex align-items-center gap-3">
            <span class="text-white">
                {{ auth()->user()->name }}
            </span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-light btn-sm">
                    DÃ©connexion
                </button>
            </form>
        </div>
    </div>
</nav>

<div class="container py-5">

    <div class="mb-4">
        <h2 class="fw-bold">Bienvenue {{ auth()->user()->name }}</h2>
        <p class="text-muted">
            GÃ©rez vos formations et suivez les inscriptions de vos apprenants.
        </p>
        <span class="badge bg-success">Compte Formateur actif</span>
    </div>

    {{-- Statistiques --}}
    <div class="row g-4 mb-5">

        <div class="col-md-4">
            <div class="card stat-card shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Mes formations</p>
                    <div class="stat-number">{{ $totalFormations }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total des inscriptions</p>
                    <div class="stat-number">{{ $totalInscriptions }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Inscriptions en attente</p>
                    <div class="stat-number text-warning">
                        {{ $inscriptionsEnAttente }}
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Mes formations --}}
    <div class="card section-card shadow-sm mb-5">
        <div class="card-body">

            <h4 class="fw-bold mb-4">Mes formations</h4>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Formation</th>
                            <th>DurÃ©e</th>
                            <th>Prix</th>
                            <th>Inscriptions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($formations as $formation)
                            <tr>
                                <td>{{ $formation->id }}</td>

                                <td class="fw-semibold">
                                    {{ $formation->title }}
                                </td>

                                <td>{{ $formation->duration }} heures</td>

                                <td>{{ number_format($formation->price, 2) }} DT</td>

                                <td>
                                    <span class="badge bg-primary">
                                        {{ $formation->inscriptions_count }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Aucune formation assignÃ©e.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

    {{-- Mes inscriptions --}}
    <div class="card section-card shadow-sm">
        <div class="card-body">

            <h4 class="fw-bold mb-4">Inscriptions de mes formations</h4>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Apprenant</th>
                            <th>Formation</th>
                            <th>Date</th>
                            <th>Statut</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($inscriptions as $inscription)
                            <tr>
                                <td>{{ $inscription->id }}</td>

                                <td>
                                    {{ $inscription->user->name ?? 'Utilisateur inconnu' }}
                                </td>

                                <td>
                                    {{ $inscription->formation->title ?? 'Formation inconnue' }}
                                </td>

                                <td>
                                    {{ $inscription->created_at->format('d/m/Y') }}
                                </td>

                                <td>
                                    @if($inscription->status === 'en_attente')
                                        <span class="badge bg-warning text-dark">
                                            En attente
                                        </span>
                                    @elseif($inscription->status === 'acceptee')
                                        <span class="badge bg-success">
                                            AcceptÃ©e
                                        </span>
                                    @elseif($inscription->status === 'refusee')
                                        <span class="badge bg-danger">
                                            RefusÃ©e
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            {{ $inscription->status }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Aucune inscription pour le moment.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

    <footer class="text-center text-muted mt-5">
        <small>Â© {{ date('Y') }} EduTozeur - Espace Formateur</small>
    </footer>

</div>

</body>
</html>