<?php

use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\DB;

/*
|--------------------------------------------------------------------------
| Console Routes — Laravel 11+ scheduling
|--------------------------------------------------------------------------
| This file is where you define all scheduled tasks for your application.
| The Schedule facade lets you chain frequency methods to control when
| each command runs.
|
| The server only needs ONE cron entry:
|   * * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
|
| Laravel then manages all the timing internally from this file.
*/

Schedule::command('posts:publish-scheduled')->everyMinute()->withoutOverlapping()->runInBackground();


// Queue Monitor - Every 5 minutes
Schedule::command('queue:monitor-synthia')->everyFiveMinutes()->runInBackground()->appendOutputTo(storage_path('logs/queue-monitor.log'));

Schedule::command('digest:send-weekly')->weeklyOn(1, '09:00')->withoutOverlapping()->runInBackground();

Schedule::command('activity:prune')->dailyAt('02:00');



Schedule::command('trending:recalculate')->everySixHours();

// Keep your existing scheduled commands here too
Schedule::command('activity:prune')->dailyAt('02:00');

Schedule::command('report:weekly')->weeklyOn(1, '9:00');
// weeklyOn(1, '9:00') = every Monday at 9:00 AM

// Keep the visit log for 180 days
Schedule::call(fn () => DB::table('post_view_logs')->where('viewed_at', '<', now()->subDays(180))->delete())
    ->daily();
