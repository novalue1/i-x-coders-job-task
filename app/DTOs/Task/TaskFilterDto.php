<?php

declare(strict_types=1);

namespace App\Dtos\Task;

use App\Dtos\BaseFilterDto;
use App\Enums\TaskStatusEnum;
use App\Enums\TaskPriorityEnum;

class TaskFilterDto extends BaseFilterDto
{
    public ?string $status = null;
    public ?string $priority = null;
    public ?int $userId = null;
    public ?string $dateFrom = null;
    public ?string $dateTo = null;

    public function __construct(
        ?string $search = null,
        ?string $sortBy = null,
        string $sortOrder = 'desc',
        int $perPage = 15,
        ?string $cursor = null,
        ?string $status = null,
        ?string $priority = null,
        ?int $userId = null,
        ?string $dateFrom = null,
        ?string $dateTo = null
    ) {
        parent::__construct($search, $sortBy, $sortOrder, $perPage, $cursor);
        $this->status = $status;
        $this->priority = $priority;
        $this->userId = $userId;
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['search'] ?? null,
            $data['sort_by'] ?? null,
            $data['sort_order'] ?? 'desc',
            isset($data['per_page']) ? (int)$data['per_page'] : 15,
            $data['cursor'] ?? null,
            $data['status'] ?? null,
            $data['priority'] ?? null,
            isset($data['user_id']) ? (int)$data['user_id'] : null,
            $data['date_from'] ?? null,
            $data['date_to'] ?? null
        );
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'status' => $this->status,
            'priority' => $this->priority,
            'user_id' => $this->userId,
            'date_from' => $this->dateFrom,
            'date_to' => $this->dateTo,
        ]);
    }

    public function hasStatusFilter(): bool
    {
        return !is_null($this->status) && TaskStatusEnum::tryFrom($this->status) !== null;
    }

    public function hasPriorityFilter(): bool
    {
        return !is_null($this->priority) && TaskPriorityEnum::tryFrom($this->priority) !== null;
    }

    public function hasUserIdFilter(): bool
    {
        return !is_null($this->userId) && $this->userId > 0;
    }

    public function hasDateRangeFilter(): bool
    {
        return !is_null($this->dateFrom) || !is_null($this->dateTo);
    }

    public function hasSearchFilter(): bool
    {
        return !is_null($this->search) && !empty(trim($this->search));
    }

    public function hasSortFilter(): bool
    {
        return !is_null($this->sortBy) && !empty(trim($this->sortBy));
    }
}
