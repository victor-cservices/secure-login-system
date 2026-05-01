<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

class ApiTokenController extends Controller
{
    public function store(LoginRequest $request): JsonResponse
    {
        $credentials = $request->toDto();
        $user = User::query()->where('email', $credentials->email)->first();

        if (! $user || ! Hash::check($credentials->password, $user->password)) {
            return response()->json([
                'message' => 'The provided credentials do not match our records.',
            ], Response::HTTP_UNAUTHORIZED);
        }

        $token = $user->createToken('api-token', ['tasks:read', 'products:pay']);

        return response()->json([
            'token' => $token->plainTextToken,
            'token_type' => 'Bearer',
        ], Response::HTTP_CREATED);
    }

    public function destroy(): JsonResponse
    {
        request()->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Token revoked.',
        ]);
    }
}
