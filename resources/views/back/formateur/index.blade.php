@extends('back.layout.layout')

@section('title', 'Gestion des formateurs')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Gestion des formateurs</h1>

    <a href="{{ route('dashboard.formateurs.create') }}"
       class="btn btn-primary">
        Ajouter un formateur
    </a>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Spécialité</th>
            <th>Image</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @forelse($formateurs as $formateur)
            <tr>
                <td>{{ $formateur->id }}</td>
                <td>{{ $formateur->name }}</td>
                <td>{{ $formateur->speciality }}</td>
                <td>
                    @if($formateur->image)
                        <img src="{{ asset('storage/' . $formateur->image) }}"
                             width="70" alt="Formateur">
                    @else
                        Aucune image
                    @endif
                </td>
                <td>
                    <a href="{{ route('dashboard.formateurs.show', $formateur->id) }}"
                       class="btn btn-info btn-sm">Voir</a>

                    <a href="{{ route('dashboard.formateurs.edit', $formateur->id) }}"
                       class="btn btn-warning btn-sm">Modifier</a>

                    <form action="{{ route('dashboard.formateurs.destroy', $formateur->id) }}"
                          method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Supprimer ce formateur ?')">
                            Supprimer
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center">
                    Aucun formateur disponible.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="mt-3">
    {{ $formateurs->links() }}
</div>

@endsection