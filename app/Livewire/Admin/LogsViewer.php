<?php

namespace App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Activitylog\Models\Activity;

#[Layout('layouts.admin')]
#[Title('Journalisation & audit')]
class LogsViewer extends Component
{
    use WithPagination;

    public string $logName = '';

    public function render()
    {
        $activities = Activity::query()
            ->when($this->logName, fn ($q) => $q->where('log_name', $this->logName))
            ->latest()
            ->paginate(40);

        return view('livewire.admin.logs-viewer', compact('activities'));
    }
}
