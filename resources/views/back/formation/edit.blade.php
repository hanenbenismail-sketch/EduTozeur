
@extends('back.layout.layout')

@section('title', 'Modifier une formation')

@section('content')

<h1 class="mb-4">Modifier une formation</h1>

<form action="{{ route('dashboard.formations.update', $formation->id) }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Titre</label>
        <input type="text" name="title" class="form-control"
               value="{{ old('title', $formation->title) }}">
        @error('title')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control"
                  rows="4">{{ old('description', $formation->description) }}</textarea>
        @error('description')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Durée (heures)</label>
        <input type="number" name="duration" class="form-control"
               value="{{ old('duration', $formation->duration) }}">
        @error('duration')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Prix</label>
        <input type="number" step="0.01" name="price"
               class="form-control"
               value="{{ old('price', $formation->price) }}">
        @error('price')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Formateur</label>
        <select name="formateur_id" class="form-select">
            <option value="">-- Sans formateur --</option>
            @foreach($formateurs as $formateur)
                <option value="{{ $formateur->id }}"
                    {{ old('formateur_id', $formation->formateur_id) == $formateur->id ? 'selected' : '' }}>
                    {{ $formateur->name }}
                </option>
            @endforeach
        </select>
        @error('formateur_id')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Image actuelle</label><br>

        @if($formation->image)
            <img src="{{ asset('storage/' . $formation->image) }}"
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

    <a href="{{ route('dashboard.formations.index') }}"
       class="btn btn-secondary">
        Annuler
    </a>

</form>

@endsection
