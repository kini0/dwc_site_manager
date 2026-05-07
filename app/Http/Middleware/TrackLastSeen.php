<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackLastSeen
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($user = $request->user()) {
            // 1 update toutes les 5 min max pour ne pas spammer la BDD
            $cacheKey = 'user-last-seen-' . $user->id;
            if (! cache()->has($cacheKey)) {
                $user->forceFill(['last_login_at' => now()])->saveQuietly();
                cache()->put($cacheKey, true, now()->addMinutes(5));
            }
        }

        return $next($request);
    }
}
