<?php

use App\Enums\UserRole;
use App\Models\Company;
use App\Models\ProjectType;
use App\Models\User;
use App\Services\ProjectService;

beforeEach(function () {
    $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);
    $this->seed(\Database\Seeders\ProjectTypesSeeder::class);
});

it('crée un projet via le service et déclenche l\'événement d\'attribution', function () {
    $client = User::factory()->create();
    $client->assignRole(UserRole::Client->value);

    $company = Company::factory()->create(['owner_user_id' => $client->id]);
    $type    = ProjectType::firstWhere('code', 'vitrine');

    $manager = User::factory()->create();
    $manager->assignRole(UserRole::ProjectManager->value);

    $svc     = app(ProjectService::class);
    $project = $svc->create([
        'company_id'      => $company->id,
        'project_type_id' => $type->id,
        'name'            => 'Test',
    ], $client);

    expect($project->status->value)->toBe('draft');
    expect($project->info)->not->toBeNull();

    Illuminate\Support\Facades\Event::fake();
    $svc->assignProjectManager($project, $manager);
    Illuminate\Support\Facades\Event::assertDispatched(\App\Events\ProjectAssigned::class);
});
