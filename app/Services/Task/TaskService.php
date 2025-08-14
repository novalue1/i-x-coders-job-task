<?php

namespace App\Services\Task;

use App\Models\Task;
use App\Repositories\Task\ITaskRepository;
use App\Dtos\Task\TaskFilterDto;
use App\Notifications\Task\TaskStatusChanged;
use App\Support\Logging\LogsActivity;
use App\Events\Task\TaskStatusUpdated;
use App\Jobs\Task\SendDailyTaskSummary;
use Illuminate\Pagination\CursorPaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Bus\Batch;
use Illuminate\Support\Facades\Bus;
use InvalidArgumentException;
use App\Jobs\Task\ProcessTaskStatusChange;

class TaskService
{
    use LogsActivity;
    
    public function __construct(
        private readonly ITaskRepository $taskRepository
    ) {}

    public function getAllTasks(TaskFilterDto $filters): CursorPaginator
    {
        return $this->taskRepository->getAllTasks($filters);
    }

    public function getUserTasks(int $userId, TaskFilterDto $filters): CursorPaginator
    {
        return $this->taskRepository->getUserTasks($userId, $filters);
    }

    public function getTasksWithFilters(TaskFilterDto $filters): CursorPaginator
    {
        return $this->taskRepository->getAllTasks($filters);
    }

    public function getCurrentUserTasks(TaskFilterDto $filters): CursorPaginator
    {
        return $this->taskRepository->getUserTasks(auth()->id(), $filters);
    }

    public function getTask(int $taskId): Task
    {
        return $this->taskRepository->findByIdOrFail($taskId);
    }

    public function getTaskById(int $taskId): Task
    {
        return $this->taskRepository->findByIdOrFail($taskId);
    }

    public function createTask(array $data): Task
    {
        $this->logInfo('Creating task', ['user_id' => $data['user_id'] ?? null]);
        return DB::transaction(function () use ($data) {
            return $this->taskRepository->create($data);
        });
    }

    public function updateTask(int $taskId, array $data): Task
    {
        return DB::transaction(function () use ($taskId, $data) {
            $task = $this->taskRepository->findByIdOrFail($taskId);
            return $this->taskRepository->update($task, $data);
        });
    }

    public function deleteTask(int $taskId): bool
    {
        $this->logInfo('Deleting task', ['task_id' => $taskId]);
        return DB::transaction(function () use ($taskId) {
            $task = $this->taskRepository->findByIdOrFail($taskId);
            return $this->taskRepository->delete($task);
        });
    }

    public function updateTaskStatus(int $taskId, string $status): Task
    {
        if (!Task::isValidStatus($status)) {
            $this->logWarning('Attempted to set invalid task status', ['task_id' => $taskId, 'status' => $status]);
            throw new InvalidArgumentException('Invalid task status.');
        }

        return DB::transaction(function () use ($taskId, $status) {
            $task = $this->taskRepository->findByIdOrFail($taskId);
            $previousStatus = $task->status;
            $updatedTask = $this->taskRepository->updateStatus($task, $status);

            $this->logNotice('Task status updated', [
                'task_id' => $taskId,
                'previous_status' => $previousStatus,
                'new_status' => $status,
            ]);

            ProcessTaskStatusChange::dispatch($updatedTask->id, $previousStatus, $status, auth()->id());

            return $updatedTask;
        });
    }

    public function duplicateTask(int $taskId): Task
    {
        $this->logInfo('Duplicating task', ['task_id' => $taskId]);
        return DB::transaction(function () use ($taskId) {
            $task = $this->taskRepository->findByIdOrFail($taskId);
            $data = $task->toArray();
            unset($data['id'], $data['created_at'], $data['updated_at']);
            return $this->taskRepository->create($data);
        });
    }

    public function bulkUpdateTaskStatus(array $taskIds, string $status): int
    {
        if (!Task::isValidStatus($status)) {
            $this->logWarning('Attempted bulk invalid task status update', ['task_ids' => $taskIds, 'status' => $status]);
            throw new InvalidArgumentException('Invalid task status.');
        }

        $this->logInfo('Bulk updating task status', ['task_ids' => $taskIds, 'status' => $status]);

        return DB::transaction(function () use ($taskIds, $status) {
            $tasks = Task::whereIn('id', $taskIds)->get(['id', 'status']);
            $previousById = $tasks->pluck('status', 'id');

            $updatedCount = $this->taskRepository->bulkUpdateStatus($taskIds, $status);

            $jobs = [];
            foreach ($tasks as $task) {
                $jobs[] = new ProcessTaskStatusChange($task->id, (string) ($previousById[$task->id] ?? $task->status), $status, auth()->id());
            }

            if (!empty($jobs)) {
                Bus::batch($jobs)->name('Bulk Task Status Change')->allowFailures()->dispatch();
            }

            return $updatedCount;
        });
    }

    public function bulkDeleteTasks(array $taskIds): int
    {
        $this->logInfo('Bulk deleting tasks', ['task_ids' => $taskIds]);
        return DB::transaction(function () use ($taskIds) {
            return $this->taskRepository->bulkDelete($taskIds);
        });
    }

    public function searchTasks(string $query, TaskFilterDto $filters): CursorPaginator
    {
        return $this->taskRepository->search($query, $filters);
    }

    public function searchUserTasks(int $userId, string $query, TaskFilterDto $filters): CursorPaginator
    {
        return $this->taskRepository->searchUserTasks($userId, $query, $filters);
    }

    public function getTasksByStatus(string $status, TaskFilterDto $filters): CursorPaginator
    {
        return $this->taskRepository->getTasksByStatus($status, $filters);
    }

    public function getUserTasksByStatus(int $userId, string $status, TaskFilterDto $filters): CursorPaginator
    {
        return $this->taskRepository->getUserTasksByStatus($userId, $status, $filters);
    }

    public function getRecentUserTasks(int $userId, int $limit = 10): Collection
    {
        return $this->taskRepository->getRecentUserTasks($userId, $limit);
    }

    public function getRecentTasks(int $limit = 10): Collection
    {
        return $this->taskRepository->getRecentTasks($limit);
    }

    public function getTasksStatistics(int $userId = null): array
    {
        return $this->taskRepository->getTasksStatistics($userId);
    }

    public function getTaskStatistics(): array
    {
        return $this->taskRepository->getTasksStatistics(auth()->id());
    }

    public function getTasksCountByStatus(int $userId = null): array
    {
        return $this->taskRepository->getUserTasksCountByStatus($userId ?? auth()->id());
    }

    public function getTaskStatusStatistics(): array
    {
        return $this->taskRepository->getUserTasksCountByStatus(auth()->id());
    }

    public function getTodaysTasks(int $userId = null): Collection
    {
        return $this->taskRepository->getTodaysTasks($userId);
    }

    public function getOverdueTasks(int $userId = null): Collection
    {
        return $this->taskRepository->getOverdueTasks($userId);
    }

    public function getTasksForDailySummary(int $userId): array
    {
        return $this->taskRepository->getTasksForDailySummary($userId);
    }

    public function userOwnsTask(int $userId, int $taskId): bool
    {
        return $this->taskRepository->userOwnsTask($userId, $taskId);
    }

    public function isTaskOwner(int $taskId, int $userId): bool
    {
        return $this->taskRepository->isTaskOwner($taskId, $userId);
    }

    public function queueDailyTaskSummaries(): void
    {
        $this->logInfo('Dispatching SendDailyTaskSummary job');
        SendDailyTaskSummary::dispatch();
    }
}
