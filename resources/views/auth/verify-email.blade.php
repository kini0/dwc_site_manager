@extends('layouts.guest')
@section('title', 'Vérifiez votre e-mail')

@section('content')
<h1 class="mb-3 text-xl font-semibold text-gray-900">Activez votre compte</h1>
<p class="text-sm text-gray-600">
    Merci pour votre inscription. Avant de commencer, cliquez sur le lien que nous vous avons envoyé par e-mail à
    <strong>{{ auth()->user()->email }}</strong> pour activer votre compte.
</p>
<p class="mt-3 text-sm text-gray-600">Vous serez alors automatiquement redirigé vers votre tableau de bord — pas besoin de vous reconnecter.</p>

@if (session('status') == 'verification-link-sent')
    <div class="mt-4 rounded-md bg-emerald-50 p-3 text-sm text-emerald-800">Un nouveau lien de vérification vient d'être envoyé.</div>
@endif

<div class="mt-6 flex items-center justify-between">
    <form method="POST" action="{{ route('verification.send') }}">@csrf
        <button type="submit" class="btn-primary">Renvoyer l'e-mail</button>
    </form>
    <form method="POST" action="{{ route('logout') }}">@csrf
        <button type="submit" class="text-sm text-gray-600 hover:underline">Se déconnecter</button>
    </form>
</div>
@endsection
