<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;
use App\Enums\TaskStatusEnum;
use App\Enums\TaskPriorityEnum;
use Illuminate\Database\Eloquent\Attributes\Scope;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'status',
        'priority',
        'user_id',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'status' => TaskStatusEnum::class,
        'priority' => TaskPriorityEnum::class,
    ];

    protected $hidden = [
        'updated_at',
    ];


    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    #[Scope]
    protected function byUser(Builder $query, int $userId): void
    {
        $query->where('user_id', $userId);
    }

    #[Scope]
    protected function byStatus(Builder $query, TaskStatusEnum $status): void
    {
        $query->where('status', $status->value);
    }

    #[Scope]
    protected function pending(Builder $query): void
    {
        $query->where('status', TaskStatusEnum::PENDING->value);
    }

    #[Scope]
    protected function inProgress(Builder $query): void
    {
        $query->where('status', TaskStatusEnum::IN_PROGRESS->value);
    }

    #[Scope]
    protected function completed(Builder $query): void
    {
        $query->where('status', TaskStatusEnum::COMPLETED->value);
    }

    #[Scope]
    protected function byPriority(Builder $query, TaskPriorityEnum $priority): void
    {
        $query->where('priority', $priority->value);
    }

    #[Scope]
    protected function highPriority(Builder $query): void
    {
        $query->where('priority', TaskPriorityEnum::HIGH->value);
    }

    #[Scope]
    protected function mediumPriority(Builder $query): void
    {
        $query->where('priority', TaskPriorityEnum::MEDIUM->value);
    }

    #[Scope]
    protected function lowPriority(Builder $query): void
    {
        $query->where('priority', TaskPriorityEnum::LOW->value);
    }

    #[Scope]
    protected function search(Builder $query, string $search): void
    {
        $query->where(function ($q) use ($search) {
            $q->whereAny(['title', 'description'], 'like', '%' . $search . '%');
        });
    }

    #[Scope]
    protected function recent(Builder $query): void
    {
        $query->orderBy('created_at', 'desc');
    }

    #[Scope]
    protected function oldest(Builder $query): void
    {
        $query->orderBy('created_at', 'asc');
    }

    public function setTitleAttribute(string $value): void
    {
        $this->attributes['title'] = trim($value);
    }

    public function setDescriptionAttribute(string $value): void
    {
        $this->attributes['description'] = trim($value);
    }

    public function getStatusColorAttribute(): string
    {
        if ($this->status instanceof TaskStatusEnum) {
            return $this->status->color();
        }
        return TaskStatusEnum::tryFrom((string) $this->status)?->color() ?? 'secondary';
    }

    public function getStatusLabelAttribute(): string
    {
        if ($this->status instanceof TaskStatusEnum) {
            return $this->status->label();
        }
        return TaskStatusEnum::tryFrom((string) $this->status)?->label() ?? 'Unknown';
    }

    public function getPriorityColorAttribute(): string
    {
        if ($this->priority instanceof TaskPriorityEnum) {
            return $this->priority->color();
        }
        return TaskPriorityEnum::tryFrom((string) $this->priority)?->color() ?? 'secondary';
    }

    public function getPriorityLabelAttribute(): string
    {
        if ($this->priority instanceof TaskPriorityEnum) {
            return $this->priority->label();
        }
        return TaskPriorityEnum::tryFrom((string) $this->priority)?->label() ?? 'Unknown';
    }

    public function getIsCompletedAttribute(): bool
    {
        return $this->status instanceof TaskStatusEnum
            ? $this->status->isCompleted()
            : TaskStatusEnum::tryFrom((string) $this->status)?->isCompleted() ?? false;
    }

    public function getIsPendingAttribute(): bool
    {
        return $this->status instanceof TaskStatusEnum
            ? $this->status->isPending()
            : TaskStatusEnum::tryFrom((string) $this->status)?->isPending() ?? false;
    }

    public function getIsInProgressAttribute(): bool
    {
        return $this->status instanceof TaskStatusEnum
            ? $this->status->isInProgress()
            : TaskStatusEnum::tryFrom((string) $this->status)?->isInProgress() ?? false;
    }

    public function markAsCompleted(): bool
    {
        return $this->update(['status' => TaskStatusEnum::COMPLETED->value]);
    }

    public function markAsInProgress(): bool
    {
        return $this->update(['status' => TaskStatusEnum::IN_PROGRESS->value]);
    }

    public function markAsPending(): bool
    {
        return $this->update(['status' => TaskStatusEnum::PENDING->value]);
    }

    public function isOwnedBy(User $user): bool
    {
        return $this->user_id === $user->id;
    }

    public function canBeModifiedBy(User $user): bool
    {
        return $this->isOwnedBy($user) || $user->isAdmin();
    }

    public static function getStatusOptions(): array
    {
        return TaskStatusEnum::options();
    }

    public static function getPriorityOptions(): array
    {
        return TaskPriorityEnum::options();
    }

    public static function isValidStatus(string $status): bool
    {
        return TaskStatusEnum::tryFrom($status) !== null;
    }

    public static function isValidPriority(string $priority): bool
    {
        return TaskPriorityEnum::tryFrom($priority) !== null;
    }
}