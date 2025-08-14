<?php

use Illuminate\Foundation\Configuration\Exceptions;

return static function (Exceptions $exceptions): void {
    $exceptions->render(function (\Throwable $e, $request) {
        if ($request->expectsJson() || $request->is('api/*')) {
            return app(\App\Exceptions\ApiExceptionHandler::class)->render($request, $e);
        }
        return null;
    });

    $exceptions->report(function (\Throwable $e) {
        if ($e instanceof \ErrorException && str_contains($e->getMessage(), 'critical')) {
            logger()->critical('Critical error occurred', [
                'exception' => $e,
                'request' => request()->all(),
                'user' => auth()->user()?->id,
            ]);
        }
    });

    $exceptions->dontReport([
        \Illuminate\Auth\AuthenticationException::class,
        \Illuminate\Validation\ValidationException::class,
        \Symfony\Component\HttpKernel\Exception\NotFoundHttpException::class,
        \Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException::class,
    ]);

    $exceptions->render(function (\Illuminate\Auth\AuthenticationException $e, $request) {
        if ($request->expectsJson()) {
            return response()->unauthorized('Authentication required');
        }
        return null;
    });

    $exceptions->render(function (\Illuminate\Validation\ValidationException $e, $request) {
        if ($request->expectsJson()) {
            return response()->validationError(
                $e->errors(),
                'The given data was invalid.'
            );
        }
        return null;
    });

    $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e, $request) {
        if ($request->expectsJson()) {
            return response()->notFound('The requested resource was not found');
        }
        return null;
    });

    $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException $e, $request) {
        if ($request->expectsJson()) {
            return response()->error('Method not allowed', 405);
        }
        return null;
    });

    $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException $e, $request) {
        if ($request->expectsJson()) {
            return response()->error('Too many requests', 429);
        }
        return null;
    });

    $exceptions->render(function (\Illuminate\Database\Eloquent\ModelNotFoundException $e, $request) {
        if ($request->expectsJson()) {
            $model = class_basename($e->getModel());
            return response()->notFound("{$model} not found");
        }
        return null;
    });

    $exceptions->render(function (\Illuminate\Auth\Access\AuthorizationException $e, $request) {
        if ($request->expectsJson()) {
            return response()->forbidden($e->getMessage() ?: 'This action is unauthorized');
        }
        return null;
    });
};


