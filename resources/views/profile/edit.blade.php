@extends('layouts.app')
@section('title', 'Mon profil')

@section('content')
<h1 class="mb-6 text-2xl font-bold">Mon profil</h1>

<div class="grid gap-6 lg:grid-cols-2">
    <div class="card p-6">
        <h2 class="mb-4 text-lg font-semibold">Informations personnelles</h2>
        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
            @csrf @method('PATCH')
            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <label class="form-label" for="first_name">Prénom</label>
                    <input id="first_name" name="first_name" class="form-input" value="{{ $user->first_name }}">
                </div>
                <div>
                    <label class="form-label" for="last_name">Nom</label>
                    <input id="last_name" name="last_name" class="form-input" value="{{ $user->last_name }}">
                </div>
            </div>
            <div>
                <label class="form-label" for="email">E-mail</label>
                <input id="email" name="email" type="email" class="form-input" value="{{ $user->email }}">
            </div>
            <div>
                <label class="form-label" for="phone">Téléphone</label>
                <input id="phone" name="phone" class="form-input" value="{{ $user->phone }}">
            </div>
            <button type="submit" class="btn-primary">Enregistrer</button>
        </form>
    </div>

    <div class="card p-6">
        <h2 class="mb-4 text-lg font-semibold">Mot de passe</h2>
        <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="form-label" for="current_password">Mot de passe actuel</label>
                <input id="current_password" name="current_password" type="password" class="form-input">
                @error('current_password', 'updatePassword') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label" for="password">Nouveau mot de passe</label>
                <input id="password" name="password" type="password" class="form-input">
                @error('password', 'updatePassword') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label" for="password_confirmation">Confirmer</label>
                <input id="password_confirmation" name="password_confirmation" type="password" class="form-input">
            </div>
            <button type="submit" class="btn-primary">Changer mon mot de passe</button>
        </form>
    </div>
</div>
@endsection
