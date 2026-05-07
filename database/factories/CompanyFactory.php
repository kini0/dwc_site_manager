<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CompanyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'owner_user_id'      => User::factory(),
            'legal_name'         => fake()->company(),
            'trade_name'         => fake()->companySuffix(),
            'legal_form'         => fake()->randomElement(['SARL', 'SAS', 'SASU', 'EURL']),
            'siret'              => str_pad((string) fake()->numberBetween(0, 99999999999999), 14, '0', STR_PAD_LEFT),
            'hq_address'         => fake()->address(),
            'commercial_contact' => [
                'name'  => fake()->name(),
                'email' => fake()->safeEmail(),
                'phone' => fake()->phoneNumber(),
            ],
            'payment_method'    => 'virement',
            'billing_frequency' => 'monthly',
        ];
    }
}
