<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\EditorMiddleware;
use App\Http\Middleware\RedirectMiddleware;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withSchedule(function (Schedule $schedule): void {
        $schedule->command('articles:publish-scheduled')->everyMinute();
        // Friday evening (Bangladesh weekend) weekly digest; skipped if the last run is still going.
        $schedule->command('newsletter:send-digest')->weeklyOn(5, '18:00')->withoutOverlapping();
    })
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => AdminMiddleware::class,
            'editor' => EditorMiddleware::class,
            'redirect' => RedirectMiddleware::class,
        ]);
        $middleware->append(RedirectMiddleware::class);
        $middleware->append(SecurityHeaders::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
