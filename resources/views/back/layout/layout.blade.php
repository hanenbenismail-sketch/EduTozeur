<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard EduTozeur')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">

        <a class="navbar-brand" href="{{ route('dashboard.home') }}">
            EduTozeur Admin
        </a>

        <div class="navbar-nav me-auto">
            <a class="nav-link" href="{{ route('dashboard.home') }}">
                Home
            </a>

            <a class="nav-link" href="{{ route('dashboard.formations.index') }}">
                Gestion des formations
            </a>

            <a class="nav-link" href="{{ route('dashboard.formateurs.index') }}">
                Gestion des formateurs
            </a>
        </div>

        <div class="d-flex align-items-center text-white gap-3">

            <span>Bienvenue {{ auth()->user()->name }}</span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit" class="btn btn-danger btn-sm">
                    Logout
                </button>
            </form>

        </div>
    </div>
</nav>

<div class="container mt-4">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')

</div>

</body>
</html>