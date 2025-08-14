<?php

declare(strict_types=1);

namespace App\Repositories\User;

use App\Models\User;
use App\Dtos\User\UserFilterDto;
use Illuminate\Pagination\CursorPaginator;
use Illuminate\Database\Eloquent\Collection;

interface IUserRepository
{
    public function getAllUsers(UserFilterDto $filters): CursorPaginator;

    public function findById(int $id): ?User;

    public function findByIdOrFail(int $id): User;

    public function findByEmail(string $email): ?User;

    public function create(array $data): User;

    public function update(User $user, array $data): User;

    public function delete(User $user): bool;

    public function search(string $query, UserFilterDto $filters): CursorPaginator;

    public function getUsersByRole(string $role, UserFilterDto $filters): CursorPaginator;

    public function getUsersByStatus(string $status, UserFilterDto $filters): CursorPaginator;

    public function getUsersWithTaskCounts(UserFilterDto $filters): CursorPaginator;

    public function getRecentUsers(int $limit = 10): Collection;

    public function getUsersStatistics(): array;

    public function bulkDelete(array $userIds): int;

    public function userExists(int $userId): bool;

    public function emailExists(string $email, ?int $excludeUserId = null): bool;

    public function getUsersForDailySummary(): Collection;
}
