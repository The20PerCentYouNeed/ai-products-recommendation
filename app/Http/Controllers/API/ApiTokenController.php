<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApiTokenController extends Controller
{
    public function issue(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (!Auth::attempt($data)) {
            abort(401);
        }

        $user = $request->user();

        abort_if(!$user->subscribed('default'), 403);

        return ['plain_text_token' => $user->createToken($data['email'])->plainTextToken];
    }

    public function revoke(Request $request, string $tokenId): JsonResponse
    {
        $user = $request->user();
        $user->tokens()->where('id', $tokenId)->delete();

        return response()->json(['revoked' => true]);
    }
}
