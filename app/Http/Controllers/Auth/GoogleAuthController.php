<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

/**
 * Implémente la connexion / inscription Google OAuth2.
 * Réponse au retour M. Prospa : "Connexion via Google : ne fonctionne pas".
 */
class GoogleAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')
            ->scopes(['openid', 'profile', 'email'])
            ->redirect();
    }

    public function callback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()->route('login')->withErrors([
                'email' => "La connexion Google a échoué. Réessayez ou utilisez votre e-mail.",
            ]);
        }

        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $googleUser->getEmail())
            ->first();

        if (! $user) {
            $user = User::create([
                'first_name'        => $googleUser->user['given_name'] ?? 'Utilisateur',
                'last_name'         => $googleUser->user['family_name'] ?? '',
                'email'             => $googleUser->getEmail(),
                'google_id'         => $googleUser->getId(),
                'avatar_url'        => $googleUser->getAvatar(),
                'email_verified_at' => now(), // Google a déjà vérifié
                'status'            => 'active',
            ]);
            $user->assignRole(UserRole::Client->value);
        } elseif (empty($user->google_id)) {
            $user->update([
                'google_id'         => $googleUser->getId(),
                'avatar_url'        => $googleUser->getAvatar() ?? $user->avatar_url,
                'email_verified_at' => $user->email_verified_at ?? now(),
            ]);
        }

        Auth::login($user, remember: true);

        return redirect()->intended(route('dashboard', absolute: false));
    }
}
