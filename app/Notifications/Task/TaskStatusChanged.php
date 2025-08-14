<?php
declare(strict_types=1);

namespace App\Notifications\Task;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Task;
use Illuminate\Contracts\Auth\Authenticatable;

class TaskStatusChanged extends Notification implements ShouldQueue
{
    use Queueable;

    protected Task $task;

    public function __construct(Task $task)
    {
        $this->task = $task;
    }

    public function via(Authenticatable $notifiable): array
    {
        return ['mail', 'database'];
    }
    
    public function toMail(Authenticatable $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('mail.task_completed_subject'))
            ->line(__('mail.task_completed_body', ['title' => $this->task->title]))
            ->action(__('View Task'), url("/tasks/{$this->task->id}"))
            ->line(__('api.ok'));
    }

    public function toArray(Authenticatable $notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'title' => $this->task->title,
            'status' => $this->task->status,
        ];
    }
}
