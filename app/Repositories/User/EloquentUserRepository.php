<?php

declare(strict_types=1);

namespace App\Repositories\User;

use App\Models\User;
use App\Models\Task;
use App\Enums\UserRoleEnum;
use App\Dtos\User\UserFilterDto;
use Illuminate\Pagination\CursorPaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class EloquentUserRepository implements IUserRepository
{
    public function getAllUsers(UserFilterDto $filters): CursorPaginator
    {
        $query = User::query();
        $query = $this->applyFilters($query, $filters);
        return $query->latest()->cursorPaginate($filters->perPage, ['*'], 'cursor', $filters->cursor);
    }

    public function findById(int $id): ?User
    {
        return User::find($id);
    }

    public function findByIdOrFail(int $id): User
    {
        return User::findOrFail($id);
    }

    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }

    public function create(array $data): User
    {
        return User::create($data);
    }

    public function update(User $user, array $data): User
    {
        $user->update($data);
        return $user->fresh();
    }

    public function delete(User $user): bool
    {
        return $user->delete();
    }

    public function search(string $query, UserFilterDto $filters): CursorPaginator
    {
        $builder = User::search($query);
        $builder = $this->applyFilters($builder, $filters);
        return $builder->latest()->cursorPaginate($filters->perPage, ['*'], 'cursor', $filters->cursor);
    }

    public function getUsersByRole(string $role, UserFilterDto $filters): CursorPaginator
    {
        $query = User::query()->where('role', $role);
        $query = $this->applyFilters($query, $filters);
        return $query->latest()->cursorPaginate($filters->perPage, ['*'], 'cursor', $filters->cursor);
    }

    public function getUsersByStatus(string $status, UserFilterDto $filters): CursorPaginator
    {
        $query = User::query()->where('status', $status);
        $query = $this->applyFilters($query, $filters);
        return $query->latest()->cursorPaginate($filters->perPage, ['*'], 'cursor', $filters->cursor);
    }

    public function getUsersWithTaskCounts(UserFilterDto $filters): CursorPaginator
    {
        $query = User::query()->withCount(['tasks', 'pendingTasks', 'inProgressTasks', 'completedTasks']);
        $query = $this->applyFilters($query, $filters);
        return $query->latest()->cursorPaginate($filters->perPage, ['*'], 'cursor', $filters->cursor);
    }

    public function getRecentUsers(int $limit = 10): Collection
    {
        return User::latest()->limit($limit)->get();
    }

    public function getUsersStatistics(): array
    {
        $totalUsers = User::count();
        $adminUsers = User::where('role', UserRoleEnum::ADMIN->value)->count();
        $regularUsers = User::where('role', UserRoleEnum::USER->value)->count();
        $activeUsers = User::where('status', 'active')->count();
        $inactiveUsers = User::where('status', 'inactive')->count();
        $verifiedUsers = User::whereNotNull('email_verified_at')->count();
        $newUsersToday = User::whereDate('created_at', Carbon::today())->count();
        $totalTasks = Task::count();
        $averageTasksPerUser = $totalUsers > 0 ? round($totalTasks / $totalUsers, 2) : 0;

        return [
            'total_users' => $totalUsers,
            'admin_users' => $adminUsers,
            'regular_users' => $regularUsers,
            'active_users' => $activeUsers,
            'inactive_users' => $inactiveUsers,
            'verified_users' => $verifiedUsers,
            'new_users_today' => $newUsersToday,
            'total_tasks' => $totalTasks,
            'average_tasks_per_user' => $averageTasksPerUser,
        ];
    }

    public function bulkDelete(array $userIds): int
    {
        return User::whereIn('id', $userIds)->delete();
    }

    public function userExists(int $userId): bool
    {
        return User::where('id', $userId)->exists();
    }

    public function emailExists(string $email, ?int $excludeUserId = null): bool
    {
        $query = User::where('email', $email);
        if ($excludeUserId) {
            $query->where('id', '!=', $excludeUserId);
        }
        return $query->exists();
    }

    public function getUsersForDailySummary(): Collection
    {
        return User::with('tasks')->select(['id', 'name', 'email'])->get();
    }

    private function applyFilters(Builder $query, UserFilterDto $filters): Builder
    {
        if ($filters->hasRoleFilter()) {
            $query->where('role', $filters->role);
        }

        if ($filters->hasStatusFilter()) {
            $query->where('status', $filters->status);
        }

        if ($filters->hasSearchFilter()) {
            $query->search($filters->search);
        }

        if ($filters->hasVerifiedFilter()) {
            $filters->verified
                ? $query->whereNotNull('email_verified_at')
                : $query->whereNull('email_verified_at');
        }

        if ($filters->hasSortFilter()) {
            $query->orderBy($filters->sortBy, $filters->sortOrder);
        }

        return $query;
    }
}
