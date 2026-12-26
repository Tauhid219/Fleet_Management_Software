<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    private const MAX_FAILED_LOGINS_PER_MINUTE = 5;

    private const TOKEN_LIFETIME_HOURS = 8;

    public function login(LoginRequest $request): JsonResponse
    {
        $key = $request->throttleKey();
        if (RateLimiter::tooManyAttempts($key, self::MAX_FAILED_LOGINS_PER_MINUTE)) {
            abort(429, 'Too many failed logins. Try again in '.RateLimiter::availableIn($key).' seconds.');
        }

        $user = User::firstWhere('email', $request->validated('email'));

        // Drivers and customers get the same answer as a wrong password.
        if (! $user?->isAdmin() || ! Hash::check($request->validated('password'), $user->password)) {
            RateLimiter::hit($key);

            throw ValidationException::withMessages(['email' => 'Wrong email or password.']);
        }

        RateLimiter::clear($key);
        $user->tokens()->where('expires_at', '<', now())->delete();
        $token = $user->createToken('web', expiresAt: now()->addHours(self::TOKEN_LIFETIME_HOURS));

        return response()->json([
            'token' => $token->plainTextToken,
            'user' => new UserResource($user),
        ]);
    }

    public function me(Request $request): UserResource
    {
        return new UserResource($request->user());
    }

    public function logout(Request $request): Response
    {
        $request->user()->currentAccessToken()->delete();

        return response()->noContent();
    }
}
