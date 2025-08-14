<?php

declare(strict_types=1);

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\Eloquent\RelationNotFoundException;
use Illuminate\Http\Exceptions\HttpException;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Validation\UnauthorizedException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException as SymfonyHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Throwable;

class ApiExceptionHandler extends ExceptionHandler
{

    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
        });
    }

    public function render($request, Throwable $exception): Response
    {
        if ($request->expectsJson() || $request->is('api/*')) {
            return $this->handleApiException($request, $exception);
        }

        return parent::render($request, $exception);
    }

    private function handleApiException(Request $request, Throwable $exception): JsonResponse
    {
        if ($exception instanceof ValidationException) {
            return response()->validationError(
                $this->formatValidationErrors($exception->errors()),
                'Validation failed'
            );
        }

        if ($exception instanceof AuthenticationException) {
            $message = $exception->getMessage() ?: 'Unauthenticated';
            return response()->unauthorized($message);
        }

        if ($exception instanceof AuthorizationException || $exception instanceof UnauthorizedException) {
            $message = $exception->getMessage() ?: 'This action is unauthorized.';
            return response()->forbidden($message);
        }

        if ($exception instanceof ModelNotFoundException) {
            $message = 'Resource not found.';
            return response()->error($message, Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        if ($exception instanceof RelationNotFoundException) {
            $message = 'Relation not found.';
            return response()->error($message, Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        if ($exception instanceof NotFoundHttpException) {
            $message = 'The requested resource was not found.';
            return response()->notFound($message);
        }

        if ($exception instanceof MethodNotAllowedHttpException) {
            $message = 'The requested method is not allowed.';
            return response()->notFound($message);
        }

        if ($exception instanceof HttpException) {
            $message = $exception->getMessage() ?: 'HTTP error occurred.';
            return response()->error($message, Response::HTTP_METHOD_NOT_ALLOWED);
        }

        if ($exception instanceof ThrottleRequestsException) {
            $message = 'Too many requests. Please try again later.';
            $headers = $exception->getHeaders();
            return response()->error($message, Response::HTTP_TOO_MANY_REQUESTS, null, $headers);
        }

        if ($exception instanceof TokenMismatchException) {
            $message = 'CSRF token mismatch.';
            return response()->forbidden($message);
        }

        if ($exception instanceof SymfonyHttpException) {
            $statusCode = $exception->getStatusCode();
            $message = $exception->getMessage() ?: 'HTTP error occurred.';
            return response()->error($message, $statusCode);
        }

        if (app()->hasDebugModeEnabled()) {
            return response()->error('Something went wrong. Please try again later.');
        }

        return response()->error(
            'Something went wrong. Please try again later.',
            Response::HTTP_INTERNAL_SERVER_ERROR,
            $this->createErrorFromException($exception)
        );
    }

    private function formatValidationErrors(array $errors): array
    {
        $formatted = [];
        
        foreach ($errors as $field => $messages) {
            $formatted[$field] = is_array($messages) ? $messages : [$messages];
        }
        
        return $formatted;
    }

    private function createErrorFromException(Throwable $exception): array
    {
        if (app()->hasDebugModeEnabled()) {
            return [
                'message' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'trace' => $exception->getTraceAsString(),
            ];
        }

        return [
            'message' => $exception->getMessage() ?: 'An error occurred',
        ];
    }
}