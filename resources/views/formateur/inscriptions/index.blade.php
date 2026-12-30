
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes inscriptions | EduTozeur</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('formateur.dashboard') }}">
            EduTozeur - Espace Formateur
        </a>

        <a href="{{ route('formateur.dashboard') }}" class="btn btn-outline-light btn-sm">
            Retour au Dashboard
        </a>
    </div>
</nav>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Gestion des inscriptions</h2>
            <p class="text-muted mb-0">
                Consultez et gÃ©rez les inscriptions Ã  vos formations.
            </p>
        </div>

        <span class="badge bg-primary fs-6">
            Total : {{ $inscriptions->total() }}
        </span>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($inscriptions->count() > 0)

        <div class="card shadow-sm border-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Apprenant</th>
                            <th>Formation</th>
                            <th>Date d'inscription</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($inscriptions as $inscription)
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

                                <td>
                                    @if($inscription->status === 'en_attente')

                                        <div class="d-flex gap-2">

                                            <form method="POST"
                                                  action="{{ route('formateur.inscriptions.updateStatus', $inscription->id) }}"
                                                  onsubmit="return confirm('Voulez-vous accepter cette inscription ?')">
                                                @csrf
                                                @method('PATCH')

                                                <input type="hidden" name="status" value="acceptee">

                                                <button type="submit" class="btn btn-success btn-sm">
                                                    Accepter
                                                </button>
                                            </form>

                                            <form method="POST"
                                                  action="{{ route('formateur.inscriptions.updateStatus', $inscription->id) }}"
                                                  onsubmit="return confirm('Voulez-vous refuser cette inscription ?')">
                                                @csrf
                                                @method('PATCH')

                                                <input type="hidden" name="status" value="refusee">

                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    Refuser
                                                </button>
                                            </form>

                                        </div>

                                    @else
                                        <span class="text-muted small">
                                            DÃ©jÃ  traitÃ©e
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
        </div>

        <div class="mt-4">
            {{ $inscriptions->links() }}
        </div>

    @else

        <div class="alert alert-info text-center">
            Aucune inscription pour le moment.
        </div>

    @endif

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
