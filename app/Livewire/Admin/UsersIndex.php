<?php

namespace App\Livewire\Admin;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Gestion des utilisateurs')]
class UsersIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $roleFilter = '';
    public string $statusFilter = '';

    public function suspend(int $userId): void
    {
        User::find($userId)?->update(['status' => 'suspended']);
        session()->flash('success', "Utilisateur suspendu.");
    }

    public function activate(int $userId): void
    {
        User::find($userId)?->update(['status' => 'active']);
        session()->flash('success', "Utilisateur réactivé.");
    }

    public function resetPassword(int $userId): void
    {
        $newPwd = Str::random(12);
        $user = User::find($userId);
        if ($user) {
            $user->update(['password' => Hash::make($newPwd)]);
            session()->flash('reset_info', "Mot de passe réinitialisé pour {$user->email} : {$newPwd}");
        }
    }

    public function changeRole(int $userId, string $newRole): void
    {
        $user = User::find($userId);
        if (! $user) return;
        $user->syncRoles([$newRole]);
        session()->flash('success', "Rôle mis à jour.");
    }

    public function render()
    {
        $query = User::query()
            ->with('roles')
            ->when($this->search, function ($q) {
                $q->where(function ($s) {
                    $s->where('email', 'like', "%{$this->search}%")
                      ->orWhere('first_name', 'like', "%{$this->search}%")
                      ->orWhere('last_name', 'like', "%{$this->search}%");
                });
            })
            ->when($this->roleFilter, fn ($q) => $q->whereHas('roles', fn ($r) => $r->where('name', $this->roleFilter)))
            ->when($this->statusFilter, fn ($q) => $q->where('status', $this->statusFilter))
            ->latest();

        return view('livewire.admin.users-index', [
            'users' => $query->paginate(25),
            'roles' => UserRole::cases(),
        ]);
    }
}
