<div>
    <h1 class="mb-6 text-2xl font-bold">Nouveau projet site</h1>

    <form wire:submit="save" class="card max-w-2xl space-y-4 p-6">
        <div>
            <label class="form-label">Nom du projet *</label>
            <input wire:model="name" class="form-input" placeholder="Ex : Site vitrine — Boulangerie Dupont">
            @error('name') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="form-label">Type de projet *</label>
            <select wire:model="project_type_id" class="form-input">
                <option value="">— Choisir —</option>
                @foreach($types as $t)
                    <option value="{{ $t->id }}">{{ $t->label }}</option>
                @endforeach
            </select>
            @error('project_type_id') <p class="form-error">{{ $message }}</p> @enderror
            <p class="form-help">Le type de projet détermine la structure de pages proposée par défaut et les fonctionnalités disponibles.</p>
        </div>

        <div>
            <label class="form-label">Chargé de projet (optionnel)</label>
            <select wire:model="project_manager_id" class="form-input">
                <option value="">— Aucun pour le moment —</option>
                @foreach($managers as $m)
                    <option value="{{ $m->id }}">{{ $m->full_name }} ({{ $m->email }})</option>
                @endforeach
            </select>
            <p class="form-help">Vous pourrez l'attribuer plus tard depuis la fiche projet.</p>
        </div>

        <div>
            <label class="form-label">Précisions / commentaires</label>
            <textarea wire:model="comment" class="form-input" rows="3"></textarea>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('client.projects.index') }}" class="btn-secondary">Annuler</a>
            <button type="submit" class="btn-primary">Créer le projet</button>
        </div>
    </form>
</div>
