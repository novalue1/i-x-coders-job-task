<?php
declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Constants\HeaderKeysConstants;
use App\Constants\ApiMessagesConstants;

class ApiKeyMiddleware
{

    public function handle(Request $request, Closure $next): Response
    {
        $apiKey = $request->header(HeaderKeysConstants::API_KEY) ?? $request->query('api_key');
        
        if (!$apiKey) {
            return response()->unauthorized(__(ApiMessagesConstants::UNAUTHORIZED));
        }

        $validApiKeys = config('app.api_keys', []);
        
        if (!in_array($apiKey, $validApiKeys)) {
            return response()->unauthorized(__(ApiMessagesConstants::UNAUTHORIZED));
        }

        return $next($request);
    }
}