<?php

namespace App\Console\Commands;

use App\Jobs\SyncFeedJob;
use App\Models\User;
use Illuminate\Console\Command;

class EnqueueDueFeeds extends Command
{
    protected $signature = 'feeds:enqueue-due';

    protected $description = 'Command to enqueue due feeds';

    public function handle()
    {
        User::query()
            ->where('feed_sync_enabled', true)
            ->whereNotNull('google_feed_url')
            ->whereNotNull('feed_next_run_at')
            ->where('feed_next_run_at', '<=', now())
            ->select('id')
            ->chunkById(500, function ($users) {
                foreach ($users as $user) {
                    SyncFeedJob::dispatch($user->id)->onQueue('feeds');
                }
            });

        return self::SUCCESS;
    }
}
