<?php

namespace App\Livewire\Admin;

use App\Enums\ProjectStatus;
use App\Enums\UserRole;
use App\Models\Project;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Tableau de bord administrateur')]
class Dashboard extends Component
{
    public string $period = '30d';

    public function render()
    {
        $stats = [
            'total_projects'     => Project::withoutGlobalScopes()->count(),
            'projects_in_progress' => Project::where('status', ProjectStatus::InProgress->value)->count(),
            'projects_validated' => Project::where('status', ProjectStatus::Validated->value)->count(),
            'projects_delivered' => Project::where('status', ProjectStatus::Delivered->value)->count(),
            'active_users'       => User::where('status', 'active')->count(),
            'role_breakdown'     => collect(UserRole::cases())->mapWithKeys(fn ($r) => [
                $r->label() => User::role($r->value)->count(),
            ])->all(),
        ];

        $statusBreakdown = collect(ProjectStatus::cases())->map(fn ($s) => [
            'status' => $s->label(),
            'value'  => $s->value,
            'count'  => Project::where('status', $s->value)->count(),
            'color'  => $s->color(),
        ])->values();

        $recentProjects = Project::with(['type', 'company', 'projectManager'])
            ->latest()->limit(10)->get();

        return view('livewire.admin.dashboard', compact('stats', 'statusBreakdown', 'recentProjects'));
    }
}
