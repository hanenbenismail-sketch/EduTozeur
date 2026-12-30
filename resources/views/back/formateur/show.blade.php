@extends('back.layout.layout')

@section('title', 'Détails du formateur')

@section('content')

<h1 class="mb-4">Détails du formateur</h1>

<div class="card shadow">
    <div class="card-body">

        <h3>{{ $formateur->name }}</h3>

        <hr>

        <p>
            <strong>Spécialité :</strong>
            {{ $formateur->speciality }}
        </p>

        <p>
            <strong>Biographie :</strong><br>
            {{ $formateur->bio }}
        </p>

        <p><strong>Image :</strong></p>

        @if($formateur->image)
            <img src="{{ asset('storage/' . $formateur->image) }}"
                 width="200"
                 class="img-thumbnail"
                 alt="Formateur">
        @else
            <p>Aucune image disponible.</p>
        @endif

        <hr>

        <a href="{{ route('dashboard.formateurs.edit', $formateur->id) }}"
           class="btn btn-warning">
            Modifier
        </a>

        <a href="{{ route('dashboard.formateurs.index') }}"
           class="btn btn-secondary">
            Retour
        </a>

    </div>
</div>

@endsection