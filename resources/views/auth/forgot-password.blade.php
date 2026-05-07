@extends('layouts.guest')
@section('title', 'Mot de passe oublié')

@section('content')
<h1 class="mb-3 text-xl font-semibold text-gray-900">Mot de passe oublié ?</h1>
<p class="mb-4 text-sm text-gray-600">Indiquez votre adresse e-mail, nous vous enverrons un lien pour réinitialiser votre mot de passe.</p>

@if (session('status'))
    <div class="mb-4 rounded-md bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('status') }}</div>
@endif

<form method="POST" action="{{ route('password.email') }}" class="space-y-4">
    @csrf
    <div>
        <label class="form-label" for="email">Adresse e-mail</label>
        <input id="email" name="email" type="email" autofocus required value="{{ old('email') }}" class="form-input">
        @error('email') <p class="form-error">{{ $message }}</p> @enderror
    </div>
    <button type="submit" class="btn-primary w-full">Envoyer le lien</button>
</form>
@endsection
