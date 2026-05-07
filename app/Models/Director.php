<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Director extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id', 'civility', 'first_name', 'last_name', 'birth_date',
        'email', 'phone_landline', 'phone_mobile',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->civility} {$this->first_name} {$this->last_name}");
    }
}
