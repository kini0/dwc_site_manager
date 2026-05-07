<?php

namespace Database\Factories;

use App\Enums\ProjectStatus;
use App\Models\Company;
use App\Models\ProjectType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProjectFactory extends Factory
{
    public function definition(): array
    {
        return [
            'company_id'         => Company::factory(),
            'project_type_id'    => ProjectType::factory(),
            'name'               => fake()->sentence(3),
            'status'             => ProjectStatus::Draft->value,
            'created_by_user_id' => User::factory(),
        ];
    }
}
