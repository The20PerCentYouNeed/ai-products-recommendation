<?php

namespace App\Console\Commands;

use App\Jobs\SyncFeedJob;
use App\Models\User;
use Illuminate\Console\Command;

class SyncFeedsCommand extends Command
{
    protected $signature = 'feeds:sync';

    protected $description = 'Enqueue feed sync jobs for users with configured feed URLs.';

    public function handle(): int
    {
        User::query()
            ->whereNotNull('google_feed_url')
            ->select('id')
            ->orderBy('id')
            ->chunkById(500, function ($users): void {
                foreach ($users as $user) {
                    SyncFeedJob::dispatch($user->id)->onQueue('feeds');
                }
            });

        $this->info('Enqueued feed sync jobs.');
        return self::SUCCESS;
    }
}
