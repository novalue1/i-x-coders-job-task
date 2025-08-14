<?php

use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\{
    HandleCors,
    ApiKeyMiddleware,
    ForceJsonResponse,
    LogApiRequests,
    RateLimitMiddleware,
    SecurityHeadersMiddleware,
    ValidateApiVersion,
    AdminMiddleware,
    RedirectIfAuthenticated,
    Authenticate
};

return static function (Middleware $middleware): void {
    $middleware->web(append: [
        SecurityHeadersMiddleware::class,
    ]);

    $middleware->api(prepend: [
        HandleCors::class,
        ForceJsonResponse::class,
        SecurityHeadersMiddleware::class,
    ]);

    $middleware->api(append: [
        LogApiRequests::class,
    ]);

    $middleware->alias([
        'api.key' => ApiKeyMiddleware::class,
        'api.version' => ValidateApiVersion::class,
        'api.rate.limit' => RateLimitMiddleware::class,
        'force.json' => ForceJsonResponse::class,
        'log.api' => LogApiRequests::class,
        'security.headers' => SecurityHeadersMiddleware::class,
        'cors' => HandleCors::class,
        'admin' => AdminMiddleware::class,
        'guest' => RedirectIfAuthenticated::class,
        'auth' => Authenticate::class,
    ]);

    $middleware->group('api.v1', [
        'api',
        'throttle:60,1', // 60 requests per minute
        ValidateApiVersion::class,
    ]);

    $middleware->group('api.auth', [
        'api',
        'auth:sanctum',
        'throttle:100,1', // 100 requests per minute for authenticated users
    ]);

    $middleware->group('api.guest', [
        'api',
        'guest',
    ]);

    $middleware->group('api.sensitive', [
        'api',
        'auth:sanctum',
        'throttle:30,1', // 30 requests per minute for sensitive operations
        'verified',
    ]);

    $middleware->group('admin', [
        'web',
        'auth',
        'admin',
    ]);
};


