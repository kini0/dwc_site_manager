<?php

namespace App\Livewire\Client\Project;

use App\Models\Project;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Mes projets')]
class ProjectsIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $statusFilter = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function delete(int $projectId): void
    {
        $project = Project::findOrFail($projectId);
        $this->authorize('delete', $project);
        $project->delete();
        session()->flash('success', "Projet supprimé.");
    }

    public function render()
    {
        $query = Project::query()
            ->with(['type', 'projectManager', 'company'])
            ->forUser(auth()->user())
            ->when($this->search,       fn ($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->when($this->statusFilter, fn ($q) => $q->where('status', $this->statusFilter))
            ->latest();

        return view('livewire.client.project.projects-index', [
            'projects' => $query->paginate(15),
        ]);
    }
}
