<?php

namespace App\Jobs\Task;

use App\Mail\Task\DailyTaskSummaryMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use App\Models\User;

class SendDailyTaskSummary implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct() {}

    public function handle(): void
    {
        User::with('tasks')
            ->select(['id', 'name', 'email'])
            ->chunk(200, function ($users) {
                foreach ($users as $user) {
                    Mail::to($user->email)->queue(new DailyTaskSummaryMail($user));
                }
            });
    }
}
