<?php

use App\Http\Controllers\Api\ApiTokenController;
use App\Http\Controllers\Api\FeedController;
use App\Http\Controllers\Api\OpenAIKeyController;
use App\Http\Controllers\Api\ProductRecommendationsController;
use App\Http\Middleware\Subscribed;
use Illuminate\Support\Facades\Route;
use Laravel\Cashier\Http\Controllers\WebhookController;

Route::post('tokens/issue', [ApiTokenController::class, 'issue']);

Route::middleware(['auth:sanctum', Subscribed::class])->group(function () {
    Route::post(
        'products/{product:external_id}/recommendations',
        ProductRecommendationsController::class
    )->middleware('throttle:60,1');

    // API tokens management.
    Route::delete('tokens/{tokenId}', [ApiTokenController::class, 'revoke']);

    // OpenAI key management.
    Route::post('/openai-key', [OpenAIKeyController::class, 'upsert']);
    Route::delete('/openai-key', [OpenAIKeyController::class, 'destroy']);

    // Google Merchant feed URL management.
    Route::post('/feed-url', [FeedController::class, 'upsert']);
    Route::delete('/feed-url', [FeedController::class, 'destroy']);

    // Feed validation (fetch + parse a few entries).
    Route::post('/feed-url/validate', [FeedController::class, 'validateUrl']);
});

Route::post('/stripe/webhook', [WebhookController::class, 'handleWebhook'])
    ->name('cashier.webhook');
