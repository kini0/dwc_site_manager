<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Crypt;

class ProjectInfo extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'opening_hours'         => 'array',
        'has_existing_site'     => 'boolean',
        'owns_domain'           => 'boolean',
        'has_google_maps'       => 'boolean',
        'business_started_on'   => 'date',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Chiffrement applicatif des credentials site existant.
     */
    protected function existingSiteCredentialsEncrypted(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? Crypt::decryptString($value) : null,
            set: fn ($value) => $value ? Crypt::encryptString($value) : null,
        );
    }
}
