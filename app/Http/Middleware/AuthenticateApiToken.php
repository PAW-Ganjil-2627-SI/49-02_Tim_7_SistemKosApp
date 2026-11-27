<?php

namespace App\Http\Middleware;

use App\Models\ApiToken;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApiToken
{
    /**
     * Handle an incoming API request using a bearer token or active session auth.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $plainTextToken = $request->bearerToken();

        if (! is_string($plainTextToken) || $plainTextToken === '') {
            if (Auth::check()) {
                return $next($request);
            }

            return response()->json([
                'message' => 'Unauthenticated.',
            ], Response::HTTP_UNAUTHORIZED);
        }

        $apiToken = ApiToken::with('user')
            ->where('token', hash('sha256', $plainTextToken))
            ->first();

        if (
            $apiToken === null
            || $apiToken->user === null
            || ($apiToken->expires_at !== null && $apiToken->expires_at->isPast())
        ) {
            return response()->json([
                'message' => 'Unauthenticated.',
            ], Response::HTTP_UNAUTHORIZED);
        }

        $apiToken->forceFill(['last_used_at' => now()])->save();

        Auth::setUser($apiToken->user);
        $request->setUserResolver(static fn (): User => $apiToken->user);
        $request->attributes->set('current_api_token', $apiToken);

        return $next($request);
    }
}
