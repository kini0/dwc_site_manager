<div>
    <h1 class="mb-6 text-2xl font-bold">Journalisation & audit</h1>

    <div class="card mb-4 p-4">
        <input wire:model.live.debounce.300ms="logName" placeholder="Filtrer par log_name (ex: default)" class="form-input max-w-sm">
    </div>

    <div class="card overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                <tr><th class="px-3 py-2 text-left">Date</th><th class="px-3 py-2 text-left">Log</th><th class="px-3 py-2 text-left">Action</th><th class="px-3 py-2 text-left">Sujet</th><th class="px-3 py-2 text-left">Acteur</th></tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($activities as $a)
                    <tr>
                        <td class="px-3 py-2 text-gray-500">{{ $a->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-3 py-2">{{ $a->log_name }}</td>
                        <td class="px-3 py-2">{{ $a->event ?? $a->description }}</td>
                        <td class="px-3 py-2 text-xs">{{ class_basename($a->subject_type) }} #{{ $a->subject_id }}</td>
                        <td class="px-3 py-2 text-xs">{{ $a->causer?->email ?? 'system' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $activities->links() }}</div>
</div>
