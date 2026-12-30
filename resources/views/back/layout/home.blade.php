@extends('back.layout.layout')

@section('title', 'Accueil Dashboard')

@section('content')

<div class="container">
    <h1 class="mb-4">Bienvenue dans votre espace d'administration</h1>

    <div class="card shadow">
        <div class="card-body">
            <h4>EduTozeur Admin</h4>
            <p>
                Gérez les formations et les formateurs de votre centre.
            </p>

            <a href="{{ route('dashboard.formations.index') }}"
               class="btn btn-primary">
                Gérer les formations
            </a>

            <a href="{{ route('dashboard.formateurs.index') }}"
               class="btn btn-success">
                Gérer les formateurs
            </a>
        </div>
    </div>
</div>

@endsection