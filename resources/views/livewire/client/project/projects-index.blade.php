<div>
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold">Mes projets</h1>
        <a href="{{ route('client.projects.create') }}" class="btn-primary">+ Nouveau projet</a>
    </div>

    <div class="card mb-4 flex flex-wrap items-center gap-3 p-4">
        <input wire:model.live.debounce.300ms="search" placeholder="Rechercher..." class="form-input max-w-xs">
        <select wire:model.live="statusFilter" class="form-input max-w-xs">
            <option value="">Tous les statuts</option>
            @foreach(\App\Enums\ProjectStatus::cases() as $s)
                <option value="{{ $s->value }}">{{ $s->label() }}</option>
            @endforeach
        </select>
    </div>

    <div class="card overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50 text-left text-xs font-medium uppercase text-gray-500">
                <tr>
                    <th class="px-4 py-3">Projet</th>
                    <th class="px-4 py-3">Type</th>
                    <th class="px-4 py-3">Statut</th>
                    <th class="px-4 py-3">Chargé de projet</th>
                    <th class="px-4 py-3">Créé le</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm">
                @forelse($projects as $project)
                    <tr>
                        <td class="px-4 py-3 font-medium">
                            <a href="{{ route('client.projects.show', $project) }}" class="text-brand-700 hover:underline">{{ $project->name }}</a>
                        </td>
                        <td class="px-4 py-3">{{ $project->type?->label }}</td>
                        <td class="px-4 py-3">
                            <span class="badge bg-{{ $project->status->color() }}-100 text-{{ $project->status->color() }}-800">
                                {{ $project->status->label() }}
                            </span>
                        </td>
                        <td class="px-4 py-3">{{ $project->projectManager?->full_name ?? '—' }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $project->created_at->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-right">
                            <button wire:click="delete({{ $project->id }})" wire:confirm="Supprimer ce projet ?" class="text-xs text-red-600 hover:underline">Supprimer</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-12 text-center text-sm text-gray-500">Aucun projet pour le moment.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $projects->links() }}</div>
</div>
