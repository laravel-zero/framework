<?php

declare(strict_types=1);

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Artisan;
use LaravelZero\Framework\Application;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\NullOutput;
use Symfony\Component\Console\Output\OutputInterface;

it('binds the output into the container', function () {
    Artisan::handle(new ArrayInput([]), $output = new NullOutput);

    expect($output)->toEqual(Application::getInstance()->get(OutputInterface::class));
});

it('schedules a command only once when it has multiple aliases', function () {
    $commands = Artisan::all();
    $events = collect(app(Schedule::class)->events())
        ->filter(fn ($event) => str_contains((string) $event->command, 'fake:foo'));

    expect($commands['fake:bar'])->toBe($commands['fake:foo'])
        ->and($commands['fake:baz'])->toBe($commands['fake:foo'])
        ->and($events)->toHaveCount(1);
});

it('binds the logger into the container', function () {
    expect(app('log'))->toBeInstanceOf(LoggerInterface::class);
});
