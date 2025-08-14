<?php

declare(strict_types=1);

namespace App\Services\User;

use App\Models\User;
use App\Repositories\User\IUserRepository;
use App\Enums\UserRoleEnum;
use App\Enums\UserStatusEnum;
use App\Dtos\User\UserFilterDto;
use App\Support\Logging\LogsActivity;
use Illuminate\Pagination\CursorPaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use InvalidArgumentException;

class UserService
{
    use LogsActivity;

    public function __construct(
        private readonly IUserRepository $userRepository
    ) {}

    public function getAllUsers(UserFilterDto $filters): CursorPaginator
    {
        return $this->userRepository->getAllUsers($filters);
    }

    public function getUsersWithTaskCounts(UserFilterDto $filters): CursorPaginator
    {
        return $this->userRepository->getUsersWithTaskCounts($filters);
    }

    public function getUser(int $userId): User
    {
        return $this->userRepository->findByIdOrFail($userId);
    }

    public function createUser(array $data): User
    {
        $this->logInfo('Creating user', ['email' => $data['email'] ?? null]);
        
        return DB::transaction(function () use ($data) {
            if (isset($data['password'])) {
                $data['password'] = Hash::make($data['password']);
            }
            
            return $this->userRepository->create($data);
        });
    }

    public function updateUser(int $userId, array $data): User
    {
        return DB::transaction(function () use ($userId, $data) {
            $user = $this->userRepository->findByIdOrFail($userId);
            
            if (isset($data['password'])) {
                $data['password'] = Hash::make($data['password']);
            }
            
            return $this->userRepository->update($user, $data);
        });
    }

    public function deleteUser(int $userId): bool
    {
        $this->logInfo('Deleting user', ['user_id' => $userId]);
        
        return DB::transaction(function () use ($userId) {
            $user = $this->userRepository->findByIdOrFail($userId);
            return $this->userRepository->delete($user);
        });
    }

    public function searchUsers(string $query, UserFilterDto $filters): CursorPaginator
    {
        return $this->userRepository->search($query, $filters);
    }

    public function getUsersByRole(string $role, UserFilterDto $filters): CursorPaginator
    {
        if (!User::isValidRole($role)) {
            throw new InvalidArgumentException('Invalid user role.');
        }
        
        return $this->userRepository->getUsersByRole($role, $filters);
    }

    public function getUsersByStatus(string $status, UserFilterDto $filters): CursorPaginator
    {
        if (!User::isValidStatus($status)) {
            throw new InvalidArgumentException('Invalid user status.');
        }
        
        return $this->userRepository->getUsersByStatus($status, $filters);
    }

    public function getRecentUsers(int $limit = 10): Collection
    {
        return $this->userRepository->getRecentUsers($limit);
    }

    public function getUsersStatistics(): array
    {
        return $this->userRepository->getUsersStatistics();
    }

    public function bulkDeleteUsers(array $userIds): int
    {
        $this->logInfo('Bulk deleting users', ['user_ids' => $userIds]);
        
        return DB::transaction(function () use ($userIds) {
            return $this->userRepository->bulkDelete($userIds);
        });
    }

    public function toggleUserRole(int $userId): User
    {
        return DB::transaction(function () use ($userId) {
            $user = $this->userRepository->findByIdOrFail($userId);
            $newRole = $user->role === UserRoleEnum::ADMIN ? UserRoleEnum::USER : UserRoleEnum::ADMIN;
            
            $this->logNotice('User role toggled', [
                'user_id' => $userId,
                'previous_role' => $user->role,
                'new_role' => $newRole,
            ]);
            
            return $this->userRepository->update($user, ['role' => $newRole]);
        });
    }

    public function userExists(int $userId): bool
    {
        return $this->userRepository->userExists($userId);
    }

    public function emailExists(string $email, ?int $excludeUserId = null): bool
    {
        return $this->userRepository->emailExists($email, $excludeUserId);
    }

    public function findByEmail(string $email): ?User
    {
        return $this->userRepository->findByEmail($email);
    }

    public function getUsersForDailySummary(): Collection
    {
        return $this->userRepository->getUsersForDailySummary();
    }

    public function updateUserRole(int $userId, string $role): User
    {
        if (!User::isValidRole($role)) {
            throw new InvalidArgumentException('Invalid user role.');
        }

        $this->logNotice('User role updated', [
            'user_id' => $userId,
            'new_role' => $role,
        ]);

        return DB::transaction(function () use ($userId, $role) {
            $user = $this->userRepository->findByIdOrFail($userId);
            return $this->userRepository->update($user, ['role' => $role]);
        });
    }

    public function updateUserStatus(int $userId, string $status): User
    {
        if (!User::isValidStatus($status)) {
            throw new InvalidArgumentException('Invalid user status.');
        }

        $this->logNotice('User status updated', [
            'user_id' => $userId,
            'new_status' => $status,
        ]);

        return DB::transaction(function () use ($userId, $status) {
            $user = $this->userRepository->findByIdOrFail($userId);
            return $this->userRepository->update($user, ['status' => $status]);
        });
    }
}
