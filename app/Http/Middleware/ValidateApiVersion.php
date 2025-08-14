<?php
declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Constants\HeaderKeysConstants;
use App\Constants\ApiMessagesConstants;

class ValidateApiVersion
{

    public function handle(Request $request, Closure $next): Response
    {
        $version = $request->header(HeaderKeysConstants::API_VERSION) ?? $request->query('version');
        
        if (!$version) {
            return response()->error(__(ApiMessagesConstants::UNAUTHORIZED), Response::HTTP_BAD_REQUEST);
        }

        $supportedVersions = ['v1'];
        
        if (!in_array($version, $supportedVersions)) {
            return response()->error(
                'Unsupported API version. Supported versions: ' . implode(', ', $supportedVersions),
                Response::HTTP_BAD_REQUEST
            );
        }

        return $next($request);
    }
}