<?php

namespace App\Services;

use App\Enums\ProjectStatus;
use App\Events\ProjectAssigned;
use App\Models\Project;
use App\Models\ProjectInfo;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ProjectService
{
    /**
     * Crée un projet et son ProjectInfo vide associé.
     */
    public function create(array $data, User $author): Project
    {
        return DB::transaction(function () use ($data, $author) {
            $project = Project::create(array_merge($data, [
                'created_by_user_id' => $author->id,
                'status'             => ProjectStatus::Draft->value,
            ]));

            $project->info()->create([]);

            return $project->fresh(['info', 'type', 'company']);
        });
    }

    /**
     * Attribue un chargé de projet.
     */
    public function assignProjectManager(Project $project, User $manager): Project
    {
        $project->update(['project_manager_id' => $manager->id]);

        event(new ProjectAssigned($project, $manager));

        return $project->fresh('projectManager');
    }

    /**
     * Transition de statut avec validation.
     */
    public function transition(Project $project, ProjectStatus $newStatus): Project
    {
        // Règles de transition (simple V1, machine à états plus stricte en V2)
        $allowed = match ($project->status) {
            ProjectStatus::Draft      => [ProjectStatus::InProgress, ProjectStatus::Archived],
            ProjectStatus::InProgress => [ProjectStatus::InReview, ProjectStatus::Archived],
            ProjectStatus::InReview   => [ProjectStatus::InProgress, ProjectStatus::Validated],
            ProjectStatus::Validated  => [ProjectStatus::Delivered, ProjectStatus::InProgress],
            ProjectStatus::Delivered  => [ProjectStatus::Archived],
            ProjectStatus::Archived   => [ProjectStatus::Draft],
            default                   => [],
        };

        if (! in_array($newStatus, $allowed, true)) {
            throw new \DomainException("Transition de statut interdite : {$project->status->value} → {$newStatus->value}");
        }

        $project->update(['status' => $newStatus->value]);

        return $project;
    }
}
