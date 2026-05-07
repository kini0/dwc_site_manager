<?php

namespace App\Models;

use App\Enums\ProjectStatus;
use App\Support\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Project extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia, LogsActivity, SoftDeletes, BelongsToTenant;

    protected $fillable = [
        'tenant_id', 'company_id', 'project_type_id', 'name', 'slug', 'status',
        'created_by_user_id', 'project_manager_id', 'comment',
        'started_at', 'target_delivery_at',
    ];

    protected $casts = [
        'status'             => ProjectStatus::class,
        'started_at'         => 'date',
        'target_delivery_at' => 'date',
    ];

    protected static function booted(): void
    {
        static::creating(function (Project $project) {
            if (empty($project->slug)) {
                $project->slug = static::generateUniqueSlug($project->name);
            }
        });
    }

    protected static function generateUniqueSlug(string $name): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 1;
        while (static::withoutGlobalScopes()->where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(ProjectType::class, 'project_type_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function projectManager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'project_manager_id');
    }

    public function info(): HasOne
    {
        return $this->hasOne(ProjectInfo::class);
    }

    public function pages(): HasMany
    {
        return $this->hasMany(Page::class)->orderBy('position');
    }

    public function rootPages(): HasMany
    {
        return $this->hasMany(Page::class)->whereNull('parent_id')->orderBy('position');
    }

    public function slides(): HasMany
    {
        return $this->hasMany(Slide::class)->orderBy('position');
    }

    public function collaborators(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'project_user')
            ->withPivot('role_in_project')
            ->withTimestamps();
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function scopeForUser(Builder $query, User $user): Builder
    {
        if ($user->isDwc()) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($user) {
            $q->whereHas('company', fn ($c) => $c->where('owner_user_id', $user->id))
              ->orWhere('project_manager_id', $user->id)
              ->orWhereHas('collaborators', fn ($c) => $c->where('users.id', $user->id));
        });
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('logo')->singleFile();
        $this->addMediaCollection('charter')->acceptsMimeTypes(['application/pdf', 'image/png', 'image/jpeg', 'image/vnd.adobe.photoshop']);
        $this->addMediaCollection('attachments');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
