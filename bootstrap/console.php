<?php

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Log;

return function (Schedule $schedule) {
    $schedule->command('tasks:send-daily-summaries')
        ->dailyAt('09:00')
        ->withoutOverlapping()
        ->runInBackground()
        ->onSuccess(function () {
            Log::info('Daily task summaries sent successfully');
        })
        ->onFailure(function () {
            Log::error('Failed to send daily task summaries');
        });
};
