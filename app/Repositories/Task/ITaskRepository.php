<?php

namespace App\Repositories\Task;

use App\Models\Task;
use App\Models\User;
use App\Dtos\Task\TaskFilterDto;
use Illuminate\Pagination\CursorPaginator;
use Illuminate\Database\Eloquent\Collection;

interface ITaskRepository
{
    public function getAllTasks(TaskFilterDto $filters): CursorPaginator;

    public function getUserTasks(int $userId, TaskFilterDto $filters): CursorPaginator;

    public function findById(int $id): ?Task;

    public function findByIdOrFail(int $id): Task;

    public function create(array $data): Task;

    public function update(Task $task, array $data): Task;

    public function delete(Task $task): bool;

    public function getTasksByStatus(string $status, TaskFilterDto $filters): CursorPaginator;

    public function getUserTasksByStatus(int $userId, string $status, TaskFilterDto $filters): CursorPaginator;

    public function search(string $query, TaskFilterDto $filters): CursorPaginator;

    public function searchUserTasks(int $userId, string $query, TaskFilterDto $filters): CursorPaginator;

    public function getUserTasksCountByStatus(int $userId): array;

    public function getRecentUserTasks(int $userId, int $limit = 10): Collection;

    public function getRecentTasks(int $limit = 10): Collection;

    public function updateStatus(Task $task, string $status): Task;

    public function getTodaysTasks(int $userId = null): Collection;

    public function getOverdueTasks(int $userId = null): Collection;

    public function getTasksStatistics(int $userId = null): array;

    public function bulkUpdateStatus(array $taskIds, string $status): int;

    public function bulkDelete(array $taskIds): int;

    public function userOwnsTask(int $userId, int $taskId): bool;

    public function getTasksForDailySummary(int $userId): array;

    public function isTaskOwner(int $taskId, int $userId): bool;
}