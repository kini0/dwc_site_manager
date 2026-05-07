<?php

namespace App\Http\Middleware;

use App\Models\ApiKey;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApiKey
{
    public function handle(Request $request, Closure $next, ?string $ability = null): Response
    {
        $rawKey = $request->header('X-API-Key') ?? $request->bearerToken();

        if (! $rawKey) {
            return response()->json(['message' => 'API key requise.', 'code' => 'API_KEY_MISSING'], 401);
        }

        $apiKey = ApiKey::where('key_hash', hash('sha256', $rawKey))->first();

        if (! $apiKey || ! $apiKey->isActive()) {
            return response()->json(['message' => 'API key invalide ou révoquée.', 'code' => 'API_KEY_INVALID'], 401);
        }

        if ($ability && ! $apiKey->hasAbility($ability)) {
            return response()->json(['message' => 'Permission insuffisante.', 'code' => 'API_KEY_FORBIDDEN'], 403);
        }

        $apiKey->forceFill(['last_used_at' => now()])->saveQuietly();
        $request->attributes->set('api_key', $apiKey);
        $request->setUserResolver(fn () => $apiKey->owner);

        return $next($request);
    }
}
