<?php

namespace App\Repositories\Task;

use App\Models\Task;
use App\Models\User;
use App\Enums\TaskStatusEnum;
use App\Dtos\Task\TaskFilterDto;
use Illuminate\Pagination\CursorPaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class EloquentTaskRepository implements ITaskRepository
{
    public function getAllTasks(TaskFilterDto $filters): CursorPaginator
    {
        $query = Task::with('user:id,name,email');
        $query = $this->applyFilters($query, $filters);
        return $query->latest()->cursorPaginate($filters->perPage, ['*'], 'cursor', $filters->cursor);
    }

    public function getUserTasks(int $userId, TaskFilterDto $filters): CursorPaginator
    {
        $query = Task::with('user:id,name,email')
            ->where('user_id', $userId);
        $query = $this->applyFilters($query, $filters);
        return $query->latest()->cursorPaginate($filters->perPage, ['*'], 'cursor', $filters->cursor);
    }

    public function findById(int $id): ?Task
    {
        return Task::with('user:id,name,email')->find($id);
    }

    public function findByIdOrFail(int $id): Task
    {
        return Task::with('user:id,name,email')->findOrFail($id);
    }

    public function create(array $data): Task
    {
        return Task::create($data);
    }

    public function update(Task $task, array $data): Task
    {
        $task->update($data);
        return $task->fresh(['user:id,name,email']);
    }

    public function delete(Task $task): bool
    {
        return $task->delete();
    }

    public function getTasksByStatus(string $status, TaskFilterDto $filters): CursorPaginator
    {
        $query = Task::with('user:id,name,email')
            ->where('status', $status);
        $query = $this->applyFilters($query, $filters);
        return $query->latest()->cursorPaginate($filters->perPage, ['*'], 'cursor', $filters->cursor);
    }

    public function getUserTasksByStatus(int $userId, string $status, TaskFilterDto $filters): CursorPaginator
    {
        $query = Task::with('user:id,name,email')
            ->where('user_id', $userId)
            ->where('status', $status);
        $query = $this->applyFilters($query, $filters);
        return $query->latest()->cursorPaginate($filters->perPage, ['*'], 'cursor', $filters->cursor);
    }

    public function search(string $query, TaskFilterDto $filters): CursorPaginator
    {
        $builder = Task::with('user:id,name,email')
            ->search($query);
        $builder = $this->applyFilters($builder, $filters);
        return $builder->latest()->cursorPaginate($filters->perPage, ['*'], 'cursor', $filters->cursor);
    }

    public function searchUserTasks(int $userId, string $query, TaskFilterDto $filters): CursorPaginator
    {
        $builder = Task::with('user:id,name,email')
            ->where('user_id', $userId)
            ->search($query);
        $builder = $this->applyFilters($builder, $filters);
        return $builder->latest()->cursorPaginate($filters->perPage, ['*'], 'cursor', $filters->cursor);
    }

    public function getUserTasksCountByStatus(int $userId): array
    {
        $counts = Task::where('user_id', $userId)
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        return [
            TaskStatusEnum::PENDING->value => $counts[TaskStatusEnum::PENDING->value] ?? 0,
            TaskStatusEnum::IN_PROGRESS->value => $counts[TaskStatusEnum::IN_PROGRESS->value] ?? 0,
            TaskStatusEnum::COMPLETED->value => $counts[TaskStatusEnum::COMPLETED->value] ?? 0,
        ];
    }

    public function getRecentUserTasks(int $userId, int $limit = 10): Collection
    {
        return Task::with('user:id,name,email')
            ->where('user_id', $userId)
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function getRecentTasks(int $limit = 10): Collection
    {
        return Task::with('user:id,name,email')
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function updateStatus(Task $task, string $status): Task
    {
        $task->update(['status' => $status]);
        return $task->fresh(['user:id,name,email']);
    }

    public function getTodaysTasks(int $userId = null): Collection
    {
        $query = Task::with('user:id,name,email')
            ->whereDate('created_at', Carbon::today());

        if ($userId) {
            $query->where('user_id', $userId);
        }

        return $query->get();
    }

    public function getOverdueTasks(int $userId = null): Collection
    {
        $query = Task::with('user:id,name,email')
            ->where('status', '!=', TaskStatusEnum::COMPLETED->value);

        if ($userId) {
            $query->where('user_id', $userId);
        }

        return $query->get();
    }

    public function getTasksStatistics(int $userId = null): array
    {
        $query = Task::query();

        if ($userId) {
            $query->where('user_id', $userId);
        }

        $totalTasks = $query->count();
        $pendingTasks = (clone $query)->where('status', TaskStatusEnum::PENDING->value)->count();
        $inProgressTasks = (clone $query)->where('status', TaskStatusEnum::IN_PROGRESS->value)->count();
        $completedTasks = (clone $query)->where('status', TaskStatusEnum::COMPLETED->value)->count();
        $todaysTasks = (clone $query)->whereDate('created_at', Carbon::today())->count();
        $thisWeekTasks = (clone $query)->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->count();
        $thisMonthTasks = (clone $query)->whereMonth('created_at', Carbon::now()->month)->count();

        $completionRate = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100, 2) : 0;

        return [
            'total_tasks' => $totalTasks,
            'pending_tasks' => $pendingTasks,
            'in_progress_tasks' => $inProgressTasks,
            'completed_tasks' => $completedTasks,
            'todays_tasks' => $todaysTasks,
            'this_week_tasks' => $thisWeekTasks,
            'this_month_tasks' => $thisMonthTasks,
            'completion_rate' => $completionRate,
        ];
    }

    public function bulkUpdateStatus(array $taskIds, string $status): int
    {
        return Task::whereIn('id', $taskIds)
            ->update(['status' => $status]);
    }

    public function bulkDelete(array $taskIds): int
    {
        return Task::whereIn('id', $taskIds)->delete();
    }

    public function userOwnsTask(int $userId, int $taskId): bool
    {
        return Task::where('id', $taskId)
            ->where('user_id', $userId)
            ->exists();
    }

    public function getTasksForDailySummary(int $userId): array
    {
        $tasks = Task::where('user_id', $userId)->get();

        return [
            'total_tasks' => $tasks->count(),
            'pending_tasks' => $tasks->where('status', TaskStatusEnum::PENDING->value),
            'in_progress_tasks' => $tasks->where('status', TaskStatusEnum::IN_PROGRESS->value),
            'completed_tasks' => $tasks->where('status', TaskStatusEnum::COMPLETED->value),
            'recent_tasks' => $tasks->sortByDesc('created_at')->take(5),
        ];
    }

    public function isTaskOwner(int $taskId, int $userId): bool
    {
        return Task::where('id', $taskId)
            ->where('user_id', $userId)
            ->exists();
    }

    private function applyFilters(Builder $query, TaskFilterDto $filters): Builder
    {
        if ($filters->hasStatusFilter()) {
            $query->where('status', $filters->status);
        }

        if ($filters->hasPriorityFilter()) {
            $query->where('priority', $filters->priority);
        }

        if ($filters->hasUserIdFilter()) {
            $query->where('user_id', $filters->userId);
        }

        if ($filters->hasSearchFilter()) {
            $query->search($filters->search);
        }

        if ($filters->hasDateRangeFilter()) {
            if ($filters->dateFrom) {
                $query->whereDate('created_at', '>=', $filters->dateFrom);
            }
            if ($filters->dateTo) {
                $query->whereDate('created_at', '<=', $filters->dateTo);
            }
        }

        if ($filters->hasSortFilter()) {
            $query->orderBy($filters->sortBy, $filters->sortOrder);
        }

        return $query;
    }
}