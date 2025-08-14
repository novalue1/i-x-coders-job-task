<?php
declare(strict_types=1);


namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Constants\HeaderKeysConstants;

class ForceJsonResponse
{

    public function handle(Request $request, Closure $next): Response
    {
        $request->headers->set(HeaderKeysConstants::ACCEPT, 'application/json');
        $request->headers->set(HeaderKeysConstants::CONTENT_TYPE, 'application/json');

        return $next($request);
    }
}