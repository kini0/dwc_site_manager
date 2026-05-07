<?php

namespace App\Livewire\Client\Project;

use App\Enums\UserRole;
use App\Models\Project;
use App\Models\User;
use App\Services\ProjectService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Projet')]
class ProjectShow extends Component
{
    public Project $project;
    public ?int $newManagerId = null;

    public function mount(Project $project): void
    {
        $this->authorize('view', $project);
        $this->project = $project->load(['type', 'company', 'projectManager', 'info', 'pages.children']);
    }

    public function assignManager(ProjectService $svc): void
    {
        $this->authorize('assign', $this->project);
        $this->validate([
            'newManagerId' => ['required', 'exists:users,id'],
        ]);

        $manager = User::findOrFail($this->newManagerId);
        $svc->assignProjectManager($this->project, $manager);

        session()->flash('success', "Projet attribué à {$manager->full_name}.");
        $this->project->refresh();
    }

    public function render()
    {
        return view('livewire.client.project.project-show', [
            'managers' => User::role([UserRole::ProjectManager->value])->orderBy('first_name')->get(),
        ]);
    }
}
