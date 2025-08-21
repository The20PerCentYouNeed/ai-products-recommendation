<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OpenAIKeyController extends Controller
{
    public function upsert(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'api_key' => ['required', 'string', 'min:10', 'max:255'],
        ]);

        $user = $request->user();
        $user->forceFill(['openai_api_key' => $validated['api_key']])->save();

        return response()->json(['saved' => true]);
    }

    public function destroy(Request $request): JsonResponse
    {
        $user = $request->user();
        $user->forceFill(['openai_api_key' => null])->save();

        return response()->json(['deleted' => true]);
    }
}
