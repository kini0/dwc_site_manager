<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProjectTypeFactory extends Factory
{
    public function definition(): array
    {
        $code = fake()->randomElement(['vitrine', 'dynamique', 'ecommerce', 'sur_mesure']);

        return [
            'code'        => $code . '_' . Str::random(4),
            'label'       => Str::title(str_replace('_', ' ', $code)),
            'description' => fake()->sentence(),
            'is_active'   => true,
        ];
    }
}
