<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Laravel\Sanctum\PersonalAccessToken;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;
use App\Enums\UserRoleEnum;
use App\Enums\UserStatusEnum;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'role' => UserRoleEnum::class,
        'status' => UserStatusEnum::class,
    ];

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function pendingTasks(): HasMany
    {
        return $this->tasks()->pending();
    }

    public function inProgressTasks(): HasMany
    {
        return $this->tasks()->inProgress();
    }

    public function completedTasks(): HasMany
    {
        return $this->tasks()->completed();
    }

    public function scopeAdmins(Builder $query): Builder
    {
        return $query->where('role', UserRoleEnum::ADMIN->value);
    }

    public function scopeRegularUsers(Builder $query): Builder
    {
        return $query->where('role', UserRoleEnum::USER->value);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', UserStatusEnum::ACTIVE->value);
    }

    public function scopeInactive(Builder $query): Builder
    {
        return $query->where('status', UserStatusEnum::INACTIVE->value);
    }

    public function scopeVerified(Builder $query): Builder
    {
        return $query->whereNotNull('email_verified_at');
    }

    public function scopeUnverified(Builder $query): Builder
    {
        return $query->whereNull('email_verified_at');
    }

    public function scopeWithTaskCounts(Builder $query): Builder
    {
        return $query->withCount([
            'tasks',
            'pendingTasks',
            'inProgressTasks',
            'completedTasks',
        ]);
    }

    public function scopeSearch(Builder $query, string $search): Builder
    {
        return $query->where(function ($q) use ($search) {
            $q->whereAny(['name', 'email'], 'like', '%' . $search . '%');
        });
    }

    public function scopeRecent(Builder $query): Builder
    {
        return $query->orderBy('created_at', 'desc');
    }

    public function isAdmin(): bool
    {
        return $this->role->isAdmin();
    }

    public function isUser(): bool
    {
        return $this->role->isUser();
    }

    public function isActive(): bool
    {
        return $this->status->isActive();
    }

    public function isInactive(): bool
    {
        return $this->status->isInactive();
    }

    public function hasRole(string $role): bool
    {
        return $this->role->value === $role;
    }

    public function hasRoleEnum(UserRoleEnum $role): bool
    {
        return $this->role === $role;
    }

    public function hasStatus(string $status): bool
    {
        return $this->status->value === $status;
    }

    public function hasStatusEnum(UserStatusEnum $status): bool
    {
        return $this->status === $status;
    }

    public function makeAdmin(): bool
    {
        return $this->update(['role' => UserRoleEnum::ADMIN]);
    }

    public function makeUser(): bool
    {
        return $this->update(['role' => UserRoleEnum::USER]);
    }

    public function activate(): bool
    {
        return $this->update(['status' => UserStatusEnum::ACTIVE]);
    }

    public function deactivate(): bool
    {
        return $this->update(['status' => UserStatusEnum::INACTIVE]);
    }

    public function canManageTask(Task $task): bool
    {
        return $this->isAdmin() || $task->user_id === $this->id;
    }

    public function canDeleteTask(Task $task): bool
    {
        return $this->isAdmin() || $task->user_id === $this->id;
    }

    public function getTasksForToday(): \Illuminate\Database\Eloquent\Collection
    {
        return $this->tasks()
            ->whereDate('created_at', Carbon::today())
            ->get();
    }

    public function getRecentTasks(int $limit = 5): \Illuminate\Database\Eloquent\Collection
    {
        return $this->tasks()
            ->recent()
            ->limit($limit)
            ->get();
    }

    public static function getRoleOptions(): array
    {
        return UserRoleEnum::options();
    }

    public static function getStatusOptions(): array
    {
        return UserStatusEnum::options();
    }

    public static function isValidRole(string $role): bool
    {
        return UserRoleEnum::isValid($role);
    }

    public static function isValidStatus(string $status): bool
    {
        return UserStatusEnum::isValid($status);
    }

    public static function findByEmail(string $email): ?self
    {
        return static::where('email', $email)->first();
    }

    public function generateApiToken(string $name = 'API Token'): string
    {
        return $this->createToken($name)->plainTextToken;
    }

    public function revokeAllTokens(): void
    {
        $this->tokens()->each(function ($token) {
            $token->delete();
        });
    }

    public function revokeCurrentToken(): void
    {
        $token = $this->currentAccessToken();
        if ($token instanceof PersonalAccessToken) {
            $token->delete();
        }
    }

    public function getTasksCompletionPercentageAttribute(): float
    {
        $totalTasks = $this->tasks_count ?? 0;
        $completedTasks = $this->completed_tasks_count ?? 0;
        
        if ($totalTasks === 0) {
            return 0.0;
        }
        
        return round(($completedTasks / $totalTasks) * 100, 1);
    }
}