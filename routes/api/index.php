<?php
declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Illuminate\Http\JsonResponse;

Route::prefix(prefix: 'v1')->group(callback: base_path(path: 'routes/api/v1/index.php'));

Route::get(
    uri: '/health',
    action: fn (): JsonResponse => response()->json(data: [
        'status' => 'ok',
        'service' => config('app.name'),
        'version' => 'v1',
        'timestamp' => now()->toISOString(),
    ])
);
