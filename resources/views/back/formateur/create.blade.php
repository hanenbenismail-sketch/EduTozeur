@extends('back.layout.layout')

@section('title', 'Ajouter un formateur')

@section('content')

<h1 class="mb-4">Ajouter un formateur</h1>

<form action="{{ route('dashboard.formateurs.store') }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <h4 class="mb-3">Informations personnelles</h4>

    <div class="mb-3">
        <label class="form-label">Nom complet</label>
        <input type="text" name="name"
               class="form-control"
               value="{{ old('name') }}"
               required>
        @error('name')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Spécialité</label>
        <input type="text" name="speciality"
               class="form-control"
               value="{{ old('speciality') }}"
               required>
        @error('speciality')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Biographie</label>
        <textarea name="bio"
                  class="form-control"
                  rows="4"
                  required>{{ old('bio') }}</textarea>
        @error('bio')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Image</label>
        <input type="file" name="image"
               class="form-control"
               accept="image/*">
        @error('image')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <hr>

    <h4 class="mb-3">Informations du compte</h4>

    <div class="mb-3">
        <label class="form-label">Adresse e-mail</label>
        <input type="email" name="email"
               class="form-control"
               value="{{ old('email') }}"
               required>
        @error('email')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Mot de passe</label>
        <input type="password" name="password"
               class="form-control"
               required>
        @error('password')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Confirmer le mot de passe</label>
        <input type="password" name="password_confirmation"
               class="form-control"
               required>
    </div>

    <button type="submit" class="btn btn-primary">
        Créer le formateur et son compte
    </button>

    <a href="{{ route('dashboard.formateurs.index') }}"
       class="btn btn-secondary">
        Annuler
    </a>

</form>

@endsection
