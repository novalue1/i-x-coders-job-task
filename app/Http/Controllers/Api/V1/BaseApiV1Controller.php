<?php

declare(strict_types=1);


namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\BaseController;
use App\Enums\ApiMessageEnum;
use App\Enums\SortOrder;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Constants\HeaderKeysConstants;

abstract class BaseApiV1Controller extends BaseController
{
    protected string $apiVersion = 'v1';

    protected int $defaultPerPage = 15;

    protected int $maxPerPage = 100;

    protected function getApiVersion(): string
    {
        return $this->apiVersion;
    }

    protected function getPerPage(): int
    {
        $perPage = (int) request()->query('per_page', (string) $this->defaultPerPage);
        return min($perPage, $this->maxPerPage);
    }

    /**
     * Get the currently authenticated user.
     *
     * @return User|null
     */
    protected function getCurrentUser(): ?User
    {
        return Auth::user();
    }

    /**
     * Check if the current user is an admin.
     *
     * @return bool
     */
    protected function isCurrentUserAdmin(): bool
    {
        $user = $this->getCurrentUser();
        return $user instanceof User && $user->isAdmin();
    }

    /**
     * Get the user ID, either from parameter (if admin) or current user.
     *
     * @param int|null $userId
     * @return int|null
     */
    protected function getUserId(?int $userId = null): ?int
    {
        if ($userId && $this->isCurrentUserAdmin()) {
            return $userId;
        }

        return Auth::id();
    }

    protected function validateSortParams(array $allowedFields = ['created_at', 'updated_at']): array
    {
        $sortBy = request()->query('sort_by', 'created_at');
        $sortOrder = request()->query('sort_order', SortOrder::DESC->value);

        if (!in_array($sortBy, $allowedFields)) {
            $sortBy = 'created_at';
        }

        if (!in_array($sortOrder, [SortOrder::ASC->value, SortOrder::DESC->value], true)) {
            $sortOrder = SortOrder::DESC->value;
        }

        return [$sortBy, $sortOrder];
    }

    protected function sendResponseWithMeta(
        mixed $data,
        array $meta,
        string|ApiMessageEnum $message = ApiMessageEnum::SUCCESS,
        int $code = Response::HTTP_OK
    ): JsonResponse {
        $baseMeta = [
            'api_version' => $this->apiVersion,
            'timestamp' => now()->toISOString(),
            'request_id' => request()->header(HeaderKeysConstants::REQUEST_ID, uniqid('req_', true)),
        ];
        return $this->sendWithMeta($data, array_merge($baseMeta, $meta), $message, $code);
    }
}