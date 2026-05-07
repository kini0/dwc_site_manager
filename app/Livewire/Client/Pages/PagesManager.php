<?php

namespace App\Livewire\Client\Pages;

use App\Models\Page;
use App\Models\Project;
use App\Services\SiteStructureService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Arborescence des pages')]
class PagesManager extends Component
{
    public Project $project;
    public string $newName = '';
    public ?int $newParentId = null;

    public function mount(Project $project): void
    {
        $this->authorize('update', $project);
        $this->project = $project;
    }

    public function addPage(): void
    {
        $this->validate([
            'newName' => ['required', 'string', 'max:180'],
            'newParentId' => ['nullable', 'exists:pages,id'],
        ]);

        $maxPos = Page::where('project_id', $this->project->id)
            ->where('parent_id', $this->newParentId)
            ->max('position') ?? -1;

        Page::create([
            'project_id'      => $this->project->id,
            'parent_id'       => $this->newParentId,
            'name'            => $this->newName,
            'position'        => $maxPos + 1,
            'is_in_main_menu' => true,
            'status'          => 'draft',
        ]);

        $this->reset('newName', 'newParentId');
        session()->flash('success', "Page ajoutée.");
    }

    public function deletePage(int $pageId): void
    {
        Page::where('project_id', $this->project->id)->where('id', $pageId)->delete();
    }

    public function reorder(array $payload, SiteStructureService $svc): void
    {
        $svc->reorder($this->project, $payload);
    }

    public function render()
    {
        $tree = app(SiteStructureService::class)->tree($this->project);

        $flatPages = $this->project->pages()->get()->map(fn ($p) => [
            'id' => $p->id, 'name' => $p->name,
        ])->all();

        return view('livewire.client.pages.pages-manager', [
            'tree' => $tree,
            'flatPages' => $flatPages,
        ]);
    }
}
