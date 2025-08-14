<?php
declare(strict_types=1);
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Cache\RateLimiter;
use Symfony\Component\HttpFoundation\Response;
use App\Constants\HeaderKeysConstants;
use App\Constants\ApiMessagesConstants;

class RateLimitMiddleware
{
    public function __construct(
        private RateLimiter $limiter
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $key = $this->resolveRequestSignature($request);
        $maxAttempts = $this->getMaxAttempts($request);
        $decayMinutes = $this->getDecayMinutes($request);

        if ($this->limiter->tooManyAttempts($key, $maxAttempts)) {
            return response()->tooManyRequests(__(ApiMessagesConstants::TOO_MANY_REQUESTS));
        }

        $this->limiter->hit($key, $decayMinutes * 60);

        $response = $next($request);

        return $this->addHeaders(
            $response, $maxAttempts,
            $this->calculateRemainingAttempts($key, $maxAttempts)
        );
    }

    private function resolveRequestSignature(Request $request): string
    {
        return sha1(implode('|', [
            $request->ip(),
            $request->userAgent(),
            $request->user()?->id ?? 'guest',
        ]));
    }

    private function getMaxAttempts(Request $request): int
    {
        return $request->header(HeaderKeysConstants::RATE_LIMIT_MAX) ?? 60;
    }

    private function getDecayMinutes(Request $request): int
    {
        return $request->header(HeaderKeysConstants::RATE_LIMIT_DECAY) ?? 1;
    }

    private function calculateRemainingAttempts(string $key, int $maxAttempts): int
    {
        return $maxAttempts - $this->limiter->attempts($key);
    }

    private function addHeaders(Response $response, int $maxAttempts, int $remainingAttempts): Response
    {
        return $response->header(HeaderKeysConstants::RATE_LIMIT_LIMIT, $maxAttempts)
                       ->header(HeaderKeysConstants::RATE_LIMIT_REMAINING, $remainingAttempts);
    }
}