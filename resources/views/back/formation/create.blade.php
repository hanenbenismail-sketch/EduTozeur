
@extends('back.layout.layout')

@section('title', 'Ajouter une formation')

@section('content')

<h1 class="mb-4">Ajouter une formation</h1>

<form action="{{ route('dashboard.formations.store') }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <div class="mb-3">
        <label class="form-label">Titre</label>
        <input type="text" name="title" class="form-control"
               value="{{ old('title') }}">
        @error('title')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control"
                  rows="4">{{ old('description') }}</textarea>
        @error('description')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Durée (heures)</label>
        <input type="number" name="duration" class="form-control"
               value="{{ old('duration') }}">
        @error('duration')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Prix</label>
        <input type="number" step="0.01" name="price"
               class="form-control" value="{{ old('price') }}">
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
                    {{ old('formateur_id') == $formateur->id ? 'selected' : '' }}>
                    {{ $formateur->name }}
                </option>
            @endforeach
        </select>
        @error('formateur_id')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Image</label>
        <input type="file" name="image" class="form-control">
        @error('image')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">
        Enregistrer
    </button>

    <a href="{{ route('dashboard.formations.index') }}"
       class="btn btn-secondary">
        Annuler
    </a>

</form>

@endsection
