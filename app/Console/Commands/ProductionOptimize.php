<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ProductionOptimize extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:production-optimize';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run all production optimization steps';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->call('config:cache');
        $this->call('route:cache');
        $this->call('view:cache');
        $this->call('event:cache');
        $this->info('All optimization caches cleared and rebuilt.');
    }
}
