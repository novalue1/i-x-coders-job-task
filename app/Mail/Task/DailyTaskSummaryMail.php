<?php

namespace App\Mail\Task;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Models\User;

class DailyTaskSummaryMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function build(): static
    {
        return $this->subject(__('mail.daily_summary.subject'))
            ->view('emails.task.daily_summary')
            ->with([
                'tasks' => $this->user->tasks,
                'user' => $this->user,
            ]);
    }
}
