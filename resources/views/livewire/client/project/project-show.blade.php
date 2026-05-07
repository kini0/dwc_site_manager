<div>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <a href="{{ route('client.projects.index') }}" class="text-sm text-gray-500 hover:underline">← Tous mes projets</a>
            <h1 class="mt-1 text-2xl font-bold">{{ $project->name }}</h1>
            <p class="text-sm text-gray-600">{{ $project->type?->label }} · {{ $project->company?->legal_name }}</p>
        </div>
        <span class="badge bg-{{ $project->status->color() }}-100 text-{{ $project->status->color() }}-800">
            {{ $project->status->label() }}
        </span>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <a href="{{ route('client.projects.info', $project) }}" class="card group p-6 hover:ring-2 hover:ring-brand-300">
            <p class="text-sm text-gray-500">Phase 2</p>
            <h3 class="mt-2 text-lg font-semibold">Informations du site</h3>
            <p class="mt-2 text-sm text-gray-600">Coordonnées, activité, design, mentions légales.</p>
            <span class="mt-4 inline-flex text-sm font-medium text-brand-600 group-hover:underline">Compléter →</span>
        </a>

        <a href="{{ route('client.projects.pages', $project) }}" class="card group p-6 hover:ring-2 hover:ring-brand-300">
            <p class="text-sm text-gray-500">Phase 3</p>
            <h3 class="mt-2 text-lg font-semibold">Arborescence des pages</h3>
            <p class="mt-2 text-sm text-gray-600">{{ $project->pages->count() }} pages définies.</p>
            <span class="mt-4 inline-flex text-sm font-medium text-brand-600 group-hover:underline">Organiser →</span>
        </a>

        <div class="card p-6">
            <p class="text-sm text-gray-500">Phase 4</p>
            <h3 class="mt-2 text-lg font-semibold">Contenus des pages</h3>
            <p class="mt-2 text-sm text-gray-600">Édition WYSIWYG, médias et galeries.</p>
            <p class="mt-4 text-xs text-gray-500">Accessible depuis chaque page de l'arborescence.</p>
        </div>
    </div>

    <div class="mt-8 card p-6">
        <h3 class="mb-4 text-lg font-semibold">Chargé de projet</h3>
        @if($project->projectManager)
            <p class="text-sm">{{ $project->projectManager->full_name }} ({{ $project->projectManager->email }})</p>
        @else
            <p class="text-sm text-gray-500">Aucun chargé de projet attribué.</p>
        @endif

        <div class="mt-4 flex gap-3">
            <select wire:model="newManagerId" class="form-input max-w-md">
                <option value="">— Choisir un chargé de projet —</option>
                @foreach($managers as $m)
                    <option value="{{ $m->id }}">{{ $m->full_name }} ({{ $m->email }})</option>
                @endforeach
            </select>
            <button wire:click="assignManager" class="btn-primary">Attribuer</button>
        </div>
    </div>
</div>
