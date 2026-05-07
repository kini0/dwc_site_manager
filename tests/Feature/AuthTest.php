<?php

use App\Models\User;

beforeEach(function () {
    $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);
});

it('permet à un nouvel utilisateur de s\'inscrire et le connecte automatiquement', function () {
    $response = $this->post('/register', [
        'first_name' => 'Marie',
        'last_name'  => 'Dupont',
        'email'      => 'marie@example.com',
        'password'   => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertRedirect(route('verification.notice'));
    expect(auth()->check())->toBeTrue();
    expect(User::where('email', 'marie@example.com')->exists())->toBeTrue();
});

it('connecte un utilisateur existant', function () {
    $user = User::factory()->create(['password' => bcrypt('password')]);

    $response = $this->post('/login', [
        'email'    => $user->email,
        'password' => 'password',
    ]);

    $response->assertRedirect(route('dashboard', absolute: false));
});

it('rejette un mot de passe invalide', function () {
    $user = User::factory()->create(['password' => bcrypt('password')]);

    $response = $this->post('/login', [
        'email'    => $user->email,
        'password' => 'wrong',
    ]);

    $response->assertSessionHasErrors('email');
});
