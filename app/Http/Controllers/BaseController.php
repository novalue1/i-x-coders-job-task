<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as LaravelController;
use App\Enums\ApiMessageEnum;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Pagination\LengthAwarePaginator;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

abstract class BaseController extends LaravelController
{
    use AuthorizesRequests, ValidatesRequests;

    protected function sendResponse(mixed $result = null, string|ApiMessageEnum $message = ApiMessageEnum::SUCCESS, int $code = Response::HTTP_OK): JsonResponse
    {
        return response()->success($result, $this->getMessageText($message), $code);
    }

    protected function sendError(
        string|ApiMessageEnum $error,
        mixed $errorMessages = [],
        int $code = Response::HTTP_NOT_FOUND,
        ?string $errorCode = null
    ): JsonResponse
    {
        return response()->error($this->getMessageText($error), $code, $errorMessages);
    }

    protected function sendPaginatedResponse(AnonymousResourceCollection $collection, string|ApiMessageEnum $message = ApiMessageEnum::DATA_RETRIEVED): JsonResponse
    {
        return response()->success($collection, $this->getMessageText($message));
    }
    
    protected function sendPaginatorResponse(LengthAwarePaginator $paginator, string|ApiMessageEnum $message = ApiMessageEnum::DATA_RETRIEVED): JsonResponse
    {
        return response()->success([
            'data' => $paginator->items(),
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'from' => $paginator->firstItem(),
                'to' => $paginator->lastItem(),
                'has_more_pages' => $paginator->hasMorePages(),
                'next_page_url' => $paginator->nextPageUrl(),
                'prev_page_url' => $paginator->previousPageUrl(),
            ],
        ], $this->getMessageText($message));
    }

    protected function sendWithMeta(
        mixed $data,
        array $meta,
        string|ApiMessageEnum $message = ApiMessageEnum::SUCCESS,
        int $code = Response::HTTP_OK
    ): JsonResponse {
        return response()->success(array_merge(['data' => $data], $meta), $this->getMessageText($message), $code);
    }

    protected function sendNoContent(): JsonResponse
    {
        return response()->json(null, Response::HTTP_NO_CONTENT);
    }

    protected function sendCreated(mixed $data = null, string|ApiMessageEnum $message = ApiMessageEnum::CREATED): JsonResponse
    {
        return response()->created($data, $this->getMessageText($message));
    }

    protected function sendUpdated(mixed $data = null, string|ApiMessageEnum $message = ApiMessageEnum::UPDATED): JsonResponse
    {
        return response()->updated($data, $this->getMessageText($message));
    }

    protected function sendDeleted(string|ApiMessageEnum $message = ApiMessageEnum::DELETED): JsonResponse
    {
        return response()->deleted($this->getMessageText($message));
    }

    protected function sendNotFound(string|ApiMessageEnum $message = ApiMessageEnum::NOT_FOUND): JsonResponse
    {
        return response()->notFound($this->getMessageText($message));
    }

    protected function sendUnauthorized(string|ApiMessageEnum $message = ApiMessageEnum::UNAUTHORIZED): JsonResponse
    {
        return response()->unauthorized($this->getMessageText($message));
    }

    protected function sendForbidden(string|ApiMessageEnum $message = ApiMessageEnum::FORBIDDEN): JsonResponse
    {
        return response()->forbidden($this->getMessageText($message));
    }

    protected function sendValidationError(mixed $errors, string|ApiMessageEnum $message = ApiMessageEnum::VALIDATION_FAILED): JsonResponse
    {
        return response()->validationError($errors, $this->getMessageText($message));
    }

    protected function getAuthenticatedUser(): ?User
    {
        return Auth::user();
    }

    protected function isAdmin(): bool
    {
        $user = Auth::user();
        return $user instanceof User && $user->isAdmin();
    }

    private function getMessageText(string|ApiMessageEnum $message): string
    {
        if ($message instanceof ApiMessageEnum) {
            return __($message->translationKey());
        }
        return __($message);
    }
}