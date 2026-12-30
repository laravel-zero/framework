<?php

namespace App\Commands;

use Illuminate\Console\Scheduling\Schedule;
use LaravelZero\Framework\Commands\Command;

class FakeFooCommand extends Command
{
    protected $signature = 'fake:foo {foo? : The bar}';

    protected $aliases = ['fake:bar', 'fake:baz'];

    public function handle()
    {
        $this->info('Foo bar');
    }

    public function schedule(Schedule $schedule): void
    {
        $schedule->command(static::class)->daily();
    }
}
