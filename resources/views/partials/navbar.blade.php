<nav class="bg-white shadow-sm" x-data="{ open: false }">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 justify-between">
            <div class="flex">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-lg font-semibold text-brand-700">
                    <span class="inline-block h-8 w-8 rounded bg-brand-500"></span>
                    {{ config('app.name') }}
                </a>
                @auth
                <div class="hidden sm:ml-8 sm:flex sm:space-x-4">
                    @if(auth()->user()->isClient())
                        <a href="{{ route('client.dashboard') }}" class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-brand-700">Tableau de bord</a>
                        <a href="{{ route('client.projects.index') }}" class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-brand-700">Mes projets</a>
                        <a href="{{ route('client.company.edit') }}" class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-brand-700">Mon entreprise</a>
                    @endif
                    @if(auth()->user()->isDwc())
                        <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-brand-700">Admin</a>
                    @endif
                </div>
                @endauth
            </div>

            <div class="flex items-center">
                @auth
                    <div class="relative" x-data="{ menu: false }">
                        <button @click="menu = !menu" class="flex items-center gap-2 rounded-full bg-gray-100 px-3 py-1.5 text-sm hover:bg-gray-200">
                            <span class="font-medium">{{ auth()->user()->full_name }}</span>
                            <svg class="h-4 w-4 text-gray-500" viewBox="0 0 20 20" fill="currentColor"><path d="M5.23 7.21a.75.75 0 011.06.02L10 11.06l3.71-3.83a.75.75 0 111.08 1.04l-4.25 4.39a.75.75 0 01-1.08 0L5.21 8.27a.75.75 0 01.02-1.06z"/></svg>
                        </button>
                        <div x-show="menu" @click.away="menu = false" class="absolute right-0 mt-2 w-48 rounded-md bg-white py-1 shadow ring-1 ring-gray-200" x-cloak>
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Mon profil</a>
                            <form method="POST" action="{{ route('logout') }}">@csrf
                                <button type="submit" class="block w-full px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-50">Se déconnecter</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-sm text-gray-700 hover:text-brand-700">Connexion</a>
                    <a href="{{ route('register') }}" class="ml-4 btn-primary">Créer un compte</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
