<?php

namespace App\Models;

use App\Enums\UserRole;
use App\Support\Traits\BelongsToTenant;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, HasRoles, LogsActivity, Notifiable, SoftDeletes;
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id', 'first_name', 'last_name', 'email', 'password',
        'google_id', 'avatar_url', 'phone', 'status', 'last_login_at',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at'     => 'datetime',
        'password'          => 'hashed',
    ];

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(UserRole::Admin->value);
    }

    public function isCollaborator(): bool
    {
        return $this->hasRole(UserRole::Collaborator->value);
    }

    public function isProjectManager(): bool
    {
        return $this->hasRole(UserRole::ProjectManager->value);
    }

    public function isClient(): bool
    {
        return $this->hasRole(UserRole::Client->value);
    }

    public function isDwc(): bool
    {
        return $this->hasAnyRole([UserRole::Admin->value, UserRole::Collaborator->value]);
    }

    public function companies(): HasMany
    {
        return $this->hasMany(Company::class, 'owner_user_id');
    }

    public function ownedProjects(): HasMany
    {
        return $this->hasMany(Project::class, 'created_by_user_id');
    }

    public function managedProjects(): HasMany
    {
        return $this->hasMany(Project::class, 'project_manager_id');
    }

    public function apiKeys(): HasMany
    {
        return $this->hasMany(ApiKey::class, 'owner_user_id');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['email', 'first_name', 'last_name', 'status'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
