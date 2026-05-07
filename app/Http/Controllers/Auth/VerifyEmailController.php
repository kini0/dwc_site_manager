<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

/**
 * Réponse au retour client (M. Prospa) :
 * "Après validation, il est automatiquement connecté".
 *
 * Le contrôleur connecte l'utilisateur si la session est invalide
 * et redirige directement vers le tableau de bord, sans re-saisie.
 */
class VerifyEmailController extends Controller
{
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
            event(new Verified($user));
        }

        if (! Auth::check()) {
            Auth::login($user);
        }

        return redirect()->intended(route('dashboard', absolute: false) . '?verified=1');
    }
}
