<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LoginRequest;
use App\Http\Resources\UserResource;
use App\Models\ApiToken;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

class AuthController extends Controller
{
    /**
     * Authenticate a user and issue a bearer API token.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $user = User::where('email', $validated['email'])->first();

        if ($user === null || ! Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'message' => 'Email atau password yang Anda masukkan salah.',
            ], Response::HTTP_UNAUTHORIZED);
        }

        $tokenData = ApiToken::createForUser(
            $user,
            $validated['device_name'] ?? 'api-token',
        );

        return response()->json([
            'message' => 'Berhasil masuk ke sistem.',
            'data' => [
                'token' => $tokenData['plainTextToken'],
                'token_type' => 'Bearer',
                'user' => (new UserResource($user))->resolve($request),
            ],
        ], Response::HTTP_OK);
    }

    /**
     * Return the currently authenticated user profile.
     */
    public function me(Request $request): UserResource
    {
        return new UserResource($request->user());
    }

    /**
     * Revoke the current API token (or all tokens if requested).
     */
    public function logout(Request $request): JsonResponse
    {
        if ($request->boolean('all_devices')) {
            $request->user()?->apiTokens()->delete();
        } else {
            $currentToken = $request->attributes->get('current_api_token');

            if ($currentToken instanceof ApiToken) {
                $currentToken->delete();
            }
        }

        return response()->json([
            'message' => 'Anda telah keluar dari sistem.',
        ], Response::HTTP_OK);
    }
}
