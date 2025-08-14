<?php

declare(strict_types=1);

namespace App\Dtos;

class BaseFilterDto
{
    public ?string $search = null;
    public ?string $sortBy = null;
    public string $sortOrder = 'desc';
    public int $perPage = 15;
    public ?string $cursor = null;

    public function __construct(
        ?string $search = null,
        ?string $sortBy = null,
        string $sortOrder = 'desc',
        int $perPage = 15,
        ?string $cursor = null
    ) {
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortOrder = $sortOrder;
        $this->perPage = $perPage;
        $this->cursor = $cursor;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['search'] ?? null,
            $data['sort_by'] ?? null,
            $data['sort_order'] ?? 'desc',
            isset($data['per_page']) ? (int)$data['per_page'] : 15,
            $data['cursor'] ?? null
        );
    }

    public function toArray(): array
    {
        return [
            'search' => $this->search,
            'sort_by' => $this->sortBy,
            'sort_order' => $this->sortOrder,
            'per_page' => $this->perPage,
            'cursor' => $this->cursor,
        ];
    }
}
