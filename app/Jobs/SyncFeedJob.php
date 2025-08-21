<?php

namespace App\Jobs;

use App\Models\Product;
use App\Models\User;
use App\Services\ParseProductsService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Laravel\Scout\ModelObserver;

class SyncFeedJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 120;

    public function __construct(public int $userId)
    {
    }

    public function handle(ParseProductsService $parser): void
    {
        $user = User::find($this->userId);

        if (!$user || !$user->google_feed_url) {
            return;
        }

        $products = ParseProductsService::parseProductsFromXml($user->google_feed_url);

        ModelObserver::disableSyncingFor(Product::class);

        $products = $user->products()->saveMany($products);

        $products->searchable();

        ModelObserver::enableSyncingFor(Product::class);
    }
}
