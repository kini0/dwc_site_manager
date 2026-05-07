<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'manage-users',
            'manage-projects',
            'manage-companies',
            'view-admin-dashboard',
            'view-logs',
            'manage-api-keys',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        $admin = Role::firstOrCreate(['name' => UserRole::Admin->value, 'guard_name' => 'web']);
        $admin->syncPermissions($permissions);

        $collab = Role::firstOrCreate(['name' => UserRole::Collaborator->value, 'guard_name' => 'web']);
        $collab->syncPermissions(['manage-projects', 'manage-companies', 'view-admin-dashboard', 'view-logs']);

        Role::firstOrCreate(['name' => UserRole::ProjectManager->value, 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => UserRole::Client->value, 'guard_name' => 'web']);
    }
}
