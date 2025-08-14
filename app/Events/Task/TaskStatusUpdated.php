<?php
declare(strict_types=1);

namespace App\Events\Task;

use App\Models\Task;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TaskStatusUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Task $task,
        public string $previousStatus,
        public string $newStatus,
        public ?int $performedById = null,
    ) {}

    public function broadcastOn(): array
    {
        return [new PrivateChannel('users.' . $this->task->user_id)];
    }

    public function broadcastAs(): string
    {
        return 'task.status.updated';
    }

    public function broadcastWith(): array
    {
        return [
            'task_id' => $this->task->id,
            'title' => $this->task->title,
            'previous_status' => $this->previousStatus,
            'new_status' => $this->newStatus,
            'user_id' => $this->task->user_id,
            'updated_at' => $this->task->updated_at?->toISOString(),
            'performed_by' => $this->performedById,
        ];
    }
}
