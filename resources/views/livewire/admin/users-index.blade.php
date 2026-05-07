<div>
    <h1 class="mb-6 text-2xl font-bold">Utilisateurs</h1>

    @if(session('reset_info'))
        <div class="mb-4 rounded bg-amber-50 p-3 text-sm text-amber-800 ring-1 ring-amber-200">{{ session('reset_info') }}</div>
    @endif

    <div class="card mb-4 flex flex-wrap items-center gap-3 p-4">
        <input wire:model.live.debounce.300ms="search" placeholder="Rechercher e-mail ou nom" class="form-input max-w-sm">
        <select wire:model.live="roleFilter" class="form-input max-w-sm">
            <option value="">Tous les rôles</option>
            @foreach($roles as $r)
                <option value="{{ $r->value }}">{{ $r->label() }}</option>
            @endforeach
        </select>
        <select wire:model.live="statusFilter" class="form-input max-w-sm">
            <option value="">Tous les statuts</option>
            <option value="active">Actif</option>
            <option value="suspended">Suspendu</option>
        </select>
    </div>

    <div class="card overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                <tr><th class="px-3 py-2 text-left">Utilisateur</th><th class="px-3 py-2 text-left">Rôle</th><th class="px-3 py-2 text-left">Statut</th><th class="px-3 py-2 text-left">Dernière connexion</th><th class="px-3 py-2 text-right">Actions</th></tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($users as $u)
                    <tr>
                        <td class="px-3 py-2">
                            <p class="font-medium">{{ $u->full_name }}</p>
                            <p class="text-xs text-gray-500">{{ $u->email }}</p>
                        </td>
                        <td class="px-3 py-2">
                            <select onchange="@this.changeRole({{ $u->id }}, this.value)" class="form-input text-xs">
                                @foreach($roles as $r)
                                    <option value="{{ $r->value }}" @selected($u->hasRole($r->value))>{{ $r->label() }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td class="px-3 py-2">
                            <span class="badge {{ $u->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                {{ $u->status }}
                            </span>
                        </td>
                        <td class="px-3 py-2 text-gray-500">{{ $u->last_login_at?->diffForHumans() ?? '—' }}</td>
                        <td class="px-3 py-2 space-x-2 text-right text-xs">
                            <button wire:click="resetPassword({{ $u->id }})" class="text-brand-600 hover:underline">Réinitialiser MdP</button>
                            @if($u->status === 'active')
                                <button wire:click="suspend({{ $u->id }})" class="text-red-600 hover:underline">Suspendre</button>
                            @else
                                <button wire:click="activate({{ $u->id }})" class="text-emerald-600 hover:underline">Réactiver</button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $users->links() }}</div>
</div>
