<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Project $project): bool
    {
        if ($user->isDwc()) {
            return true;
        }

        return $project->company->owner_user_id === $user->id
            || $project->project_manager_id === $user->id
            || $project->collaborators()->where('users.id', $user->id)->exists();
    }

    public function create(User $user): bool
    {
        return $user->isClient() || $user->isDwc();
    }

    public function update(User $user, Project $project): bool
    {
        return $this->view($user, $project);
    }

    public function delete(User $user, Project $project): bool
    {
        return $user->isAdmin() || $project->company->owner_user_id === $user->id;
    }

    public function assign(User $user, Project $project): bool
    {
        return $user->isAdmin() || $project->company->owner_user_id === $user->id;
    }
}
