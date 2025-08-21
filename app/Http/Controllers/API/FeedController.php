<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Jobs\SyncFeedJob;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FeedController extends Controller
{
    public function upsert(Request $request)
    {
        $validated = $request->validate([
            'google_feed_url' => ['nullable', 'url', 'max:2048'],
        ]);

        $user = $request->user();
        $feedUrl = $validated['google_feed_url'] ?? $user->google_feed_url;

        if (!$feedUrl) {
            return response()->json([
                'message' => 'The given data was invalid.',
                'errors' => [
                    'google_feed_url' => ['No feed URL provided and no stored URL found.'],
                ],
            ], 422);
        }

        $user->forceFill([
            'google_feed_url' => $feedUrl,
        ])->save();

        SyncFeedJob::dispatch($user->id);

        return UserResource::make($user);
    }

    public function destroy(Request $request): JsonResponse
    {
        $user = $request->user();
        $user->forceFill(['google_feed_url' => null])->save();

        return response()->json(['deleted' => true]);
    }
}
