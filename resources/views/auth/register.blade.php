@extends('layouts.guest')
@section('title', 'Créer un compte')

@section('content')
<h1 class="mb-6 text-xl font-semibold text-gray-900">Créer mon compte</h1>

<form method="POST" action="{{ route('register') }}" class="space-y-4">
    @csrf
    <div class="grid grid-cols-2 gap-3">
        <div>
            <label class="form-label" for="first_name">Prénom</label>
            <input id="first_name" name="first_name" type="text" required value="{{ old('first_name') }}" class="form-input">
            @error('first_name') <p class="form-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="form-label" for="last_name">Nom</label>
            <input id="last_name" name="last_name" type="text" required value="{{ old('last_name') }}" class="form-input">
            @error('last_name') <p class="form-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label class="form-label" for="email">Adresse e-mail</label>
        <input id="email" name="email" type="email" required value="{{ old('email') }}" class="form-input">
        @error('email') <p class="form-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="form-label" for="password">Mot de passe</label>
        <input id="password" name="password" type="password" required class="form-input">
        <p class="form-help">Minimum 6 caractères.</p>
        @error('password') <p class="form-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="form-label" for="password_confirmation">Confirmer le mot de passe</label>
        <input id="password_confirmation" name="password_confirmation" type="password" required class="form-input">
    </div>

    <button type="submit" class="btn-primary w-full">Créer mon compte</button>
</form>

<p class="mt-6 text-center text-sm text-gray-600">
    Déjà un compte ?
    <a href="{{ route('login') }}" class="font-medium text-brand-600 hover:underline">Se connecter</a>
</p>
@endsection
