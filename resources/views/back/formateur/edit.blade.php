@extends('back.layout.layout')

@section('title', 'Modifier un formateur')

@section('content')

<h1 class="mb-4">Modifier un formateur</h1>

<form action="{{ route('dashboard.formateurs.update', $formateur->id) }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Nom</label>
        <input type="text" name="name"
               class="form-control"
               value="{{ old('name', $formateur->name) }}">
        @error('name')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Spécialité</label>
        <input type="text" name="speciality"
               class="form-control"
               value="{{ old('speciality', $formateur->speciality) }}">
        @error('speciality')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Biographie</label>
        <textarea name="bio"
                  class="form-control"
                  rows="4">{{ old('bio', $formateur->bio) }}</textarea>
        @error('bio')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Image actuelle</label><br>

        @if($formateur->image)
            <img src="{{ asset('storage/' . $formateur->image) }}"
                 width="120" class="mb-2" alt="Image actuelle">
        @else
            <p>Aucune image</p>
        @endif
    </div>

    <div class="mb-3">
        <label class="form-label">Nouvelle image (facultatif)</label>
        <input type="file" name="image" class="form-control">
        @error('image')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">
        Mettre à jour
    </button>

    <a href="{{ route('dashboard.formateurs.index') }}"
       class="btn btn-secondary">
        Annuler
    </a>

</form>

@endsection