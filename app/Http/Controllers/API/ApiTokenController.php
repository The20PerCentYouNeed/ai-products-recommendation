<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiTokenController extends Controller
{
    public function issue(Request $request): JsonResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'abilities' => ['array'],
            'abilities.*' => ['string'],
        ]);

        $token = $user->createToken(
            $validated['name'],
            $validated['abilities'] ?? ['*']
        );

        return response()->json([
            'plain_text_token' => $token->plainTextToken,
        ]);
    }

    public function revoke(Request $request, string $tokenId): JsonResponse
    {
        $user = $request->user();
        $user->tokens()->where('id', $tokenId)->delete();

        return response()->json(['revoked' => true]);
    }
}
