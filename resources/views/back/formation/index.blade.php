
@extends('back.layout.layout')

@section('title', 'Gestion des formations')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Gestion des formations</h1>

    <a href="{{ route('dashboard.formations.create') }}"
       class="btn btn-primary">
        Ajouter une formation
    </a>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Titre</th>
            <th>Formateur</th>
            <th>Durée</th>
            <th>Prix</th>
            <th>Image</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @forelse($formations as $formation)
            <tr>
                <td>{{ $formation->id }}</td>
                <td>{{ $formation->title }}</td>

                <td>
                    @if($formation->formateur)
                        {{ $formation->formateur->name }}
                    @else
                        <span class="text-muted">Non assigné</span>
                    @endif
                </td>

                <td>{{ $formation->duration }}</td>
                <td>{{ $formation->price }}</td>

                <td>
                    @if($formation->image)
                        <img src="{{ asset('storage/' . $formation->image) }}"
                             width="70" alt="Formation">
                    @else
                        Aucune image
                    @endif
                </td>

                <td>
                    <a href="{{ route('dashboard.formations.show', $formation->id) }}"
                       class="btn btn-info btn-sm">Voir</a>

                    <a href="{{ route('dashboard.formations.edit', $formation->id) }}"
                       class="btn btn-warning btn-sm">Modifier</a>

                    <form action="{{ route('dashboard.formations.destroy', $formation->id) }}"
                          method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Voulez-vous supprimer cette formation ?')">
                            Supprimer
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center">
                    Aucune formation disponible.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="mt-3">
    {{ $formations->links() }}
</div>

@endsection
