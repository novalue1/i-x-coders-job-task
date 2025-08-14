<?php

declare(strict_types=1);

namespace App\Dtos\User;

use App\Dtos\BaseFilterDto;
use App\Enums\UserRoleEnum;
use App\Enums\UserStatusEnum;

class UserFilterDto extends BaseFilterDto
{
    public ?string $role = null;
    public ?string $status = null;
    public ?bool $verified = null;

    public function __construct(
        ?string $search = null,
        ?string $sortBy = null,
        string $sortOrder = 'desc',
        int $perPage = 15,
        ?string $cursor = null,
        ?string $role = null,
        ?string $status = null,
        ?bool $verified = null
    ) {
        parent::__construct($search, $sortBy, $sortOrder, $perPage, $cursor);
        $this->role = $role;
        $this->status = $status;
        $this->verified = $verified;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['search'] ?? null,
            $data['sort_by'] ?? null,
            $data['sort_order'] ?? 'desc',
            isset($data['per_page']) ? (int)$data['per_page'] : 15,
            $data['cursor'] ?? null,
            $data['role'] ?? null,
            $data['status'] ?? null,
            isset($data['verified']) ? filter_var($data['verified'], FILTER_VALIDATE_BOOLEAN) : null
        );
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'role' => $this->role,
            'status' => $this->status,
            'verified' => $this->verified,
        ]);
    }

    public function hasRoleFilter(): bool
    {
        return !is_null($this->role) && UserRoleEnum::isValid($this->role);
    }

    public function hasStatusFilter(): bool
    {
        return !is_null($this->status) && UserStatusEnum::isValid($this->status);
    }

    public function hasVerifiedFilter(): bool
    {
        return !is_null($this->verified);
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
