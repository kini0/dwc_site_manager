<?php

namespace App\Services;

use App\Models\ApiKey;
use App\Models\User;
use Illuminate\Support\Str;

class ApiKeyService
{
    /**
     * Génère une nouvelle API key. Retourne ['model' => ApiKey, 'plain_key' => string].
     * La clé en clair n'est affichée qu'une seule fois.
     */
    public function generate(User $owner, string $name, array $abilities = ['*'], ?\DateTimeInterface $expiresAt = null): array
    {
        $plain  = 'dwc_' . Str::random(48);
        $hash   = hash('sha256', $plain);
        $prefix = substr($plain, 0, 8);

        $key = ApiKey::create([
            'owner_user_id' => $owner->id,
            'name'          => $name,
            'key_hash'      => $hash,
            'prefix'        => $prefix,
            'abilities'     => $abilities,
            'expires_at'    => $expiresAt,
        ]);

        return ['model' => $key, 'plain_key' => $plain];
    }

    public function revoke(ApiKey $key): void
    {
        $key->update(['revoked_at' => now()]);
    }
}
