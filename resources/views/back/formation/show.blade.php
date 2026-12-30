
@extends('back.layout.layout')

@section('title', 'Détails de la formation')

@section('content')

<h1 class="mb-4">Détails de la formation</h1>

<div class="card shadow">
    <div class="card-body">

        <h3>{{ $formation->title }}</h3>

        <hr>

        <p>
            <strong>Description :</strong><br>
            {{ $formation->description }}
        </p>

        <p>
            <strong>Durée :</strong>
            {{ $formation->duration }} heures
        </p>

        <p>
            <strong>Prix :</strong>
            {{ number_format($formation->price, 2) }}
        </p>

        <p><strong>Image :</strong></p>

        @if($formation->image)
            <img src="{{ asset('storage/' . $formation->image) }}"
                 width="200" class="img-thumbnail" alt="Formation">
        @else
            <p>Aucune image disponible.</p>
        @endif

        <hr>

        <a href="{{ route('dashboard.formations.edit', $formation->id) }}"
           class="btn btn-warning">
            Modifier
        </a>

        <a href="{{ route('dashboard.formations.index') }}"
           class="btn btn-secondary">
            Retour
        </a>

    </div>
</div>

@endsection
