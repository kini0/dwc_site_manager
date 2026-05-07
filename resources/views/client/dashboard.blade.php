@extends('layouts.app')
@section('title', 'Mon tableau de bord')

@section('content')
@php
    $user = auth()->user();
    $company = $user->companies()->first();
    $projects = $user->companies()->with('projects.type')->get()->pluck('projects')->flatten();
    $needsCompany = ! $company;
    $hasProjects = $projects->count() > 0;
@endphp

<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-900">Bonjour {{ $user->first_name }} 👋</h1>
    <p class="text-sm text-gray-600">Suivez l'avancement de votre site web et complétez les informations nécessaires.</p>
</div>

@if($needsCompany)
    <div class="mb-6 card border border-amber-200 bg-amber-50 p-6">
        <h2 class="font-semibold text-amber-900">Étape 1 — Compléter mon profil entreprise</h2>
        <p class="mt-2 text-sm text-amber-800">Pour démarrer, indiquez les informations légales et le dirigeant de votre entreprise.</p>
        <a href="{{ route('client.company.edit') }}" class="btn-primary mt-4">Compléter mon profil</a>
    </div>
@endif

<div class="grid gap-6 lg:grid-cols-3">
    <div class="card p-6">
        <p class="text-sm text-gray-500">Mon entreprise</p>
        <p class="mt-2 text-lg font-semibold">{{ $company?->legal_name ?? '—' }}</p>
        <a href="{{ route('client.company.edit') }}" class="mt-4 block text-sm text-brand-600 hover:underline">Voir / modifier →</a>
    </div>
    <div class="card p-6">
        <p class="text-sm text-gray-500">Projets en cours</p>
        <p class="mt-2 text-3xl font-semibold">{{ $projects->where('status.value', 'in_progress')->count() }}</p>
        <a href="{{ route('client.projects.index') }}" class="mt-4 block text-sm text-brand-600 hover:underline">Tous mes projets →</a>
    </div>
    <div class="card p-6">
        <p class="text-sm text-gray-500">Action rapide</p>
        @if($company)
            <a href="{{ route('client.projects.create') }}" class="btn-primary mt-4 w-full">+ Nouveau projet site</a>
        @else
            <p class="mt-2 text-sm text-gray-600">Complétez d'abord votre entreprise.</p>
        @endif
    </div>
</div>
@endsection
