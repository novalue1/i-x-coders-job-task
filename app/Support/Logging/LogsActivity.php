<?php

namespace App\Support\Logging;

use Illuminate\Support\Facades\Log;
use Throwable;

trait LogsActivity
{
    protected string $logChannel = 'api';

    protected function logInfo(string $message, array $context = []): void
    {
        $this->logger()->info($message, $this->enrichContext($context));
    }

    protected function logNotice(string $message, array $context = []): void
    {
        $this->logger()->notice($message, $this->enrichContext($context));
    }

    protected function logWarning(string $message, array $context = []): void
    {
        $this->logger()->warning($message, $this->enrichContext($context));
    }

    protected function logError(string $message, array $context = []): void
    {
        $this->logger()->error($message, $this->enrichContext($context));
    }

    protected function logCritical(string $message, array $context = []): void
    {
        $this->logger()->critical($message, $this->enrichContext($context));
    }

    protected function logDebug(string $message, array $context = []): void
    {
        $this->logger()->debug($message, $this->enrichContext($context));
    }

    protected function logException(Throwable $exception, ?string $message = null, array $context = [], string $level = 'error'): void
    {
        $exceptionContext = [
            'exception' => [
                'class' => get_class($exception),
                'message' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'trace' => app()->isProduction() ? null : $exception->getTraceAsString(),
            ],
        ];

        $payload = $this->enrichContext(array_merge($exceptionContext, $context));

        $logger = $this->logger();
        if (method_exists($logger, $level)) {
            $logger->{$level}($message ?: 'Unhandled exception', $payload);
        } else {
            $logger->error($message ?: 'Unhandled exception', $payload);
        }
    }

    protected function logger()
    {
        return Log::channel($this->logChannel);
    }

    protected function enrichContext(array $context = []): array
    {
        try {
            $request = request();
        } catch (Throwable) {
            $request = null;
        }

        $correlationId = $request?->header('X-Request-ID') ?? $context['request_id'] ?? null;

        $requestContext = $request ? [
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'request_id' => $correlationId ?? uniqid('req_', true),
            'user_id' => auth()->id(),
            'request_data' => $this->sanitizeRequestData($request->all()),
        ] : [];

        $base = [
            'class' => static::class,
            'environment' => app()->environment(),
        ];

        return array_filter(array_merge($base, $requestContext, $context), static function ($value) {
            return $value !== null && $value !== '';
        });
    }

    protected function sanitizeRequestData(array $data): array
    {
        $sensitiveKeys = [
            'password', 'password_confirmation', 'current_password',
            'token', 'access_token', 'refresh_token',
            'authorization', 'Authorization',
        ];

        $clean = $data;
        foreach ($sensitiveKeys as $key) {
            if (array_key_exists($key, $clean)) {
                $clean[$key] = '*** redacted ***';
            }
        }
        return $clean;
    }
}


