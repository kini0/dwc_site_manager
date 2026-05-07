<!doctype html>
<html lang="fr" class="h-full bg-gray-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin — @yield('title', 'Tableau de bord')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="h-full font-sans text-gray-900 antialiased">
    <div class="flex min-h-full">
        <aside class="hidden w-64 bg-gray-900 px-4 py-6 text-gray-100 lg:block">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-2 text-lg font-semibold">
                <span class="inline-block h-8 w-8 rounded bg-brand-500"></span>
                DWC Admin
            </a>
            <nav class="mt-8 space-y-1 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="block rounded px-3 py-2 hover:bg-gray-800">Tableau de bord</a>
                <a href="{{ route('admin.users.index') }}" class="block rounded px-3 py-2 hover:bg-gray-800">Utilisateurs</a>
                <a href="{{ route('admin.logs') }}" class="block rounded px-3 py-2 hover:bg-gray-800">Logs / Audit</a>
            </nav>
        </aside>

        <div class="flex-1">
            @include('partials.navbar')
            <main class="px-4 py-8 sm:px-6 lg:px-8">
                @if (session('success'))
                    <div class="mb-4 rounded-md bg-emerald-50 p-3 text-sm text-emerald-800 ring-1 ring-emerald-200">{{ session('success') }}</div>
                @endif
                {{ $slot ?? '' }}
                @yield('content')
            </main>
        </div>
    </div>
    @livewireScripts
</body>
</html>
