<?php
declare(strict_types=1);

namespace App\Http\Middleware;

use App\Constants\HeaderKeysConstants;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HandleCors
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->getMethod() === "OPTIONS") {
            return response('', Response::HTTP_OK)
                ->header(HeaderKeysConstants::ACCESS_CONTROL_ALLOW_ORIGIN, $this->getAllowedOrigin($request))
                ->header(HeaderKeysConstants::ACCESS_CONTROL_ALLOW_METHODS, 'GET, POST, PUT, DELETE, PATCH, OPTIONS')
                ->header(HeaderKeysConstants::ACCESS_CONTROL_ALLOW_HEADERS, 'Content-Type, Authorization, X-Requested-With, X-API-Key, Accept, Origin')
                ->header(HeaderKeysConstants::ACCESS_CONTROL_ALLOW_CREDENTIALS, 'true')
                ->header(HeaderKeysConstants::ACCESS_CONTROL_MAX_AGE, '86400');
        }

        $response = $next($request);

        $response->headers->set(HeaderKeysConstants::ACCESS_CONTROL_ALLOW_ORIGIN, $this->getAllowedOrigin($request));
        $response->headers->set(HeaderKeysConstants::ACCESS_CONTROL_ALLOW_METHODS, 'GET, POST, PUT, DELETE, PATCH, OPTIONS');
        $response->headers->set(HeaderKeysConstants::ACCESS_CONTROL_ALLOW_HEADERS, 'Content-Type, Authorization, X-Requested-With, X-API-Key, Accept, Origin');
        $response->headers->set(HeaderKeysConstants::ACCESS_CONTROL_ALLOW_CREDENTIALS, 'true');

        return $response;
    }

    private function getAllowedOrigin(Request $request): string
    {
        $origin = $request->headers->get('Origin');
        $allowedOrigins = config('cors.allowed_origins', ['*']);

        if (in_array('*', $allowedOrigins)) {
            return '*';
        }

        return in_array($origin, $allowedOrigins) ? $origin : '';
    }
}