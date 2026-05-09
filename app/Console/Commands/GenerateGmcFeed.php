<?php

namespace App\Console\Commands;

use App\Services\GmcFeedGenerator;
use Illuminate\Console\Command;

class GenerateGmcFeed extends Command
{
    protected $signature = 'feed:generate';
    protected $description = 'Generate and cache the Google Merchant Center product feed';

    public function handle(GmcFeedGenerator $generator): void
    {
        $this->info('Generating GMC feed...');
        $generator->generate();
        $this->info('Feed generated and cached for 24 hours.');
    }
}
