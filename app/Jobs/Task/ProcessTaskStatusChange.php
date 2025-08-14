<?php

namespace App\Jobs\Task;

use App\Events\Task\TaskStatusUpdated;
use App\Models\Task;
use App\Notifications\Task\TaskStatusChanged;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Notification;

class ProcessTaskStatusChange implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $taskId,
        public string $previousStatus,
        public string $newStatus,
        public ?int $performedById = null,
    ) {}

    public function handle(): void
    {
        $task = Task::with('user')->find($this->taskId);
        if (!$task) {
            return;
        }

        if ($task->user) {
            Notification::send($task->user, new TaskStatusChanged($task));
        }
        event(new TaskStatusUpdated($task, $this->previousStatus, $this->newStatus, $this->performedById));
    }
}


