<div>
    <div class="mb-6">
        <a href="{{ route('client.projects.pages', $page->project_id) }}" class="text-sm text-gray-500 hover:underline">← Arborescence</a>
        <h1 class="mt-1 text-2xl font-bold">Édition — {{ $page->name }}</h1>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="card p-6 lg:col-span-2">
            <h2 class="mb-4 text-lg font-semibold">{{ $editingId ? 'Modifier le bloc' : 'Ajouter un bloc' }}</h2>
            <form wire:submit="save" class="space-y-4">
                <div>
                    <label class="form-label">Type de bloc</label>
                    <select wire:model.live="type" class="form-input">
                        @foreach($contentTypes as $t)
                            <option value="{{ $t->value }}">{{ $t->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="form-label">Titre</label>
                    <input wire:model="title" class="form-input">
                </div>
                <div>
                    <label class="form-label">Sous-titre</label>
                    <input wire:model="subtitle" class="form-input">
                </div>

                @if(in_array($type, ['text','image','gallery']))
                    <div>
                        <label class="form-label">Contenu</label>
                        <textarea wire:model="body" rows="8" class="form-input" placeholder="Saisissez votre contenu (HTML basique : gras, italique, liens, listes…)"></textarea>
                        <p class="form-help">Le HTML est filtré pour la sécurité (balises sûres uniquement).</p>
                    </div>
                @endif

                @if($type === 'image')
                    <div>
                        <label class="form-label">Image principale</label>
                        <input type="file" wire:model="mainImage" accept="image/*">
                        <input wire:model="caption" class="form-input mt-2" placeholder="Légende">
                    </div>
                @endif

                @if($type === 'gallery')
                    <div>
                        <label class="form-label">Images de la galerie</label>
                        <input type="file" wire:model="galleryImages" multiple accept="image/*">
                    </div>
                @endif

                <div>
                    <label class="form-label">Remarque interne</label>
                    <textarea wire:model="note" rows="2" class="form-input"></textarea>
                </div>

                <div class="flex justify-end gap-3">
                    @if($editingId)
                        <button type="button" wire:click="$set('editingId', null)" class="btn-secondary">Annuler</button>
                    @endif
                    <button type="submit" class="btn-primary">{{ $editingId ? 'Mettre à jour' : 'Ajouter' }}</button>
                </div>
            </form>
        </div>

        <div class="card p-6">
            <h2 class="mb-4 text-lg font-semibold">Blocs existants</h2>
            @forelse($page->contents as $c)
                <div class="mb-3 rounded border border-gray-200 p-3">
                    <p class="text-xs uppercase text-gray-500">{{ $c->type?->label() }}</p>
                    <p class="mt-1 font-medium">{{ $c->title ?: '(sans titre)' }}</p>
                    <div class="mt-2 flex gap-2 text-xs">
                        <button wire:click="edit({{ $c->id }})" class="text-brand-600 hover:underline">Modifier</button>
                        <button wire:click="delete({{ $c->id }})" wire:confirm="Supprimer ce bloc ?" class="text-red-600 hover:underline">Supprimer</button>
                    </div>
                </div>
            @empty
                <p class="text-sm text-gray-500">Aucun bloc encore.</p>
            @endforelse
        </div>
    </div>
</div>
