<div>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <a href="{{ route('client.projects.show', $project) }}" class="text-sm text-gray-500 hover:underline">← Retour au projet</a>
            <h1 class="mt-1 text-2xl font-bold">Arborescence des pages</h1>
            <p class="text-sm text-gray-600">{{ $project->name }}</p>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="card p-6 lg:col-span-2">
            <h2 class="mb-4 text-lg font-semibold">Structure du site</h2>
            @if(count($tree) === 0)
                <p class="text-sm text-gray-500">Aucune page pour le moment. Ajoutez-en une à droite.</p>
            @else
                <ul class="space-y-2">
                    @foreach($tree as $page)
                        <li>
                            <div class="flex items-center justify-between rounded border border-gray-200 px-3 py-2">
                                <div>
                                    <a href="{{ route('client.pages.edit', $page['id']) }}" class="font-medium text-brand-700 hover:underline">{{ $page['name'] }}</a>
                                    <p class="text-xs text-gray-500">/{{ $page['slug'] }}</p>
                                </div>
                                <button wire:click="deletePage({{ $page['id'] }})" wire:confirm="Supprimer cette page ?" class="text-xs text-red-600">Supprimer</button>
                            </div>
                            @if(! empty($page['children']))
                                <ul class="ml-6 mt-2 space-y-2">
                                    @foreach($page['children'] as $child)
                                        <li class="flex items-center justify-between rounded border border-gray-200 px-3 py-2">
                                            <div>
                                                <a href="{{ route('client.pages.edit', $child['id']) }}" class="font-medium text-brand-700 hover:underline">└ {{ $child['name'] }}</a>
                                                <p class="text-xs text-gray-500">/{{ $child['slug'] }}</p>
                                            </div>
                                            <button wire:click="deletePage({{ $child['id'] }})" wire:confirm="Supprimer cette page ?" class="text-xs text-red-600">Supprimer</button>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="card p-6">
            <h2 class="mb-4 text-lg font-semibold">+ Nouvelle page</h2>
            <form wire:submit="addPage" class="space-y-4">
                <div>
                    <label class="form-label">Nom de la page *</label>
                    <input wire:model="newName" class="form-input" placeholder="Ex : À propos">
                    @error('newName') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label">Page parente</label>
                    <select wire:model="newParentId" class="form-input">
                        <option value="">— Aucune (racine) —</option>
                        @foreach($flatPages as $p)
                            <option value="{{ $p['id'] }}">{{ $p['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn-primary w-full">Ajouter</button>
            </form>
        </div>
    </div>
</div>
