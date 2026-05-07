<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
            'device'   => ['nullable', 'string', 'max:120'],
        ]);

        $user = User::where('email', $data['email'])->first();
        if (! $user || ! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages(['email' => __('auth.failed')]);
        }
        if ($user->status !== 'active') {
            throw ValidationException::withMessages(['email' => 'Compte inactif.']);
        }

        $token = $user->createToken(
            $data['device'] ?? 'api-token',
            ['*'],
            now()->addMinutes((int) config('sanctum.expiration', 1440))
        )->plainTextToken;

        return response()->json([
            'token'      => $token,
            'token_type' => 'Bearer',
            'expires_in' => (int) config('sanctum.expiration', 1440) * 60,
            'user'       => [
                'id'         => $user->id,
                'email'      => $user->email,
                'full_name'  => $user->full_name,
                'roles'      => $user->getRoleNames(),
            ],
        ]);
    }

    public function refresh(Request $request): JsonResponse
    {
        $current = $request->user()->currentAccessToken();
        $token = $request->user()->createToken('api-token-refresh', $current?->abilities ?? ['*'])->plainTextToken;
        $current?->delete();

        return response()->json(['token' => $token, 'token_type' => 'Bearer']);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Déconnecté.']);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user();
        return response()->json([
            'data' => [
                'id'        => $user->id,
                'email'     => $user->email,
                'full_name' => $user->full_name,
                'roles'     => $user->getRoleNames(),
            ],
        ]);
    }
}
