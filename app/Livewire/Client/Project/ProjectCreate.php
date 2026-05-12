<?php

namespace App\Livewire\Client\Project;

use App\Enums\UserRole;
use App\Models\ProjectType;
use App\Models\User;
use App\Services\ProjectService;
use App\Services\SiteStructureService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Nouveau projet site')]
class ProjectCreate extends Component
{
    public string $name = '';
    public ?int $project_type_id = null;
    public ?int $project_manager_id = null;
    public ?string $comment = null;

    /** Pré-vérification : un utilisateur sans entreprise ne peut pas créer de projet. */
    public function mount()
    {
        if (! auth()->user()->companies()->exists()) {
            session()->flash('warning', "Vous devez d'abord enregistrer votre profil entreprise avant de créer un projet.");
            return $this->redirect(route('client.company.edit'), navigate: true);
        }
    }

    public function rules(): array
    {
        return [
            'name'               => ['required', 'string', 'max:180'],
            'project_type_id'    => ['required', 'exists:project_types,id'],
            'project_manager_id' => ['nullable', 'exists:users,id'],
            'comment'            => ['nullable', 'string'],
        ];
    }

    public function save(ProjectService $svc, SiteStructureService $structure): void
    {
        $data = $this->validate();

        $company = auth()->user()->companies()->first();

        // Garde-fou : on ne devrait jamais arriver ici (mount() nous protège), mais au cas où.
        if (! $company) {
            $this->addError('save_error', "Aucune entreprise rattachée à votre compte. Complétez votre profil entreprise d'abord.");
            return;
        }

        try {
            $project = $svc->create([
                'company_id'         => $company->id,
                'project_type_id'    => $data['project_type_id'],
                'name'               => $data['name'],
                'project_manager_id' => $data['project_manager_id'] ?? null,
                'comment'            => $data['comment'],
            ], auth()->user());

            $structure->bootstrapDefaultStructure($project);

            if ($project->project_manager_id) {
                $svc->assignProjectManager($project, User::find($project->project_manager_id));
            }
        } catch (\Throwable $e) {
            $this->addError('save_error', "Erreur lors de la création du projet : " . $e->getMessage());
            return;
        }

        session()->flash('success', "Projet « {$project->name} » créé avec succès.");
        $this->redirect(route('client.projects.show', $project), navigate: true);
    }

    public function render()
    {
        return view('livewire.client.project.project-create', [
            'types'    => ProjectType::active()->orderBy('label')->get(),
            'managers' => User::role([UserRole::ProjectManager->value])->orderBy('first_name')->get(),
        ]);
    }
}
