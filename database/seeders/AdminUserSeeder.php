<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@dwc-sites.fr'],
            [
                'first_name'        => 'Admin',
                'last_name'         => 'DWC',
                'password'          => Hash::make('password'),
                'email_verified_at' => now(),
                'status'            => 'active',
            ]
        );
        $admin->syncRoles([UserRole::Admin->value]);

        $manager = User::updateOrCreate(
            ['email' => 'pm@dwc-sites.fr'],
            [
                'first_name'        => 'Chef',
                'last_name'         => 'Projet',
                'password'          => Hash::make('password'),
                'email_verified_at' => now(),
                'status'            => 'active',
            ]
        );
        $manager->syncRoles([UserRole::ProjectManager->value]);

        $client = User::updateOrCreate(
            ['email' => 'client@example.com'],
            [
                'first_name'        => 'Marie',
                'last_name'         => 'Dupont',
                'password'          => Hash::make('password'),
                'email_verified_at' => now(),
                'status'            => 'active',
            ]
        );
        $client->syncRoles([UserRole::Client->value]);
    }
}
