@extends('layouts.guest')
@section('title', 'Nouveau mot de passe')

@section('content')
<h1 class="mb-3 text-xl font-semibold text-gray-900">Nouveau mot de passe</h1>
<form method="POST" action="{{ route('password.store') }}" class="space-y-4">
    @csrf
    <input type="hidden" name="token" value="{{ $request->route('token') }}">
    <div>
        <label class="form-label" for="email">Adresse e-mail</label>
        <input id="email" name="email" type="email" required value="{{ old('email', $request->email) }}" class="form-input">
        @error('email') <p class="form-error">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="form-label" for="password">Nouveau mot de passe</label>
        <input id="password" name="password" type="password" required class="form-input">
        @error('password') <p class="form-error">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="form-label" for="password_confirmation">Confirmer</label>
        <input id="password_confirmation" name="password_confirmation" type="password" required class="form-input">
    </div>
    <button type="submit" class="btn-primary w-full">Mettre à jour</button>
</form>
@endsection
