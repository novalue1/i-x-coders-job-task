<?php

declare(strict_types=1);

namespace App\Constants;

class HeaderKeysConstants
{
    public const API_KEY = 'X-API-Key';
    public const API_VERSION = 'Accept-Version';
    public const REQUEST_ID = 'X-Request-ID';
    
    public const RATE_LIMIT_MAX = 'X-RateLimit-Max';
    public const RATE_LIMIT_DECAY = 'X-RateLimit-Decay';
    public const RATE_LIMIT_LIMIT = 'X-RateLimit-Limit';
    public const RATE_LIMIT_REMAINING = 'X-RateLimit-Remaining';
    public const RETRY_AFTER = 'Retry-After';
    
    public const CONTENT_TYPE = 'Content-Type';
    public const ACCEPT = 'Accept';
    public const AUTHORIZATION = 'Authorization';
    
    public const ACCESS_CONTROL_ALLOW_ORIGIN = 'Access-Control-Allow-Origin';
    public const ACCESS_CONTROL_ALLOW_METHODS = 'Access-Control-Allow-Methods';
    public const ACCESS_CONTROL_ALLOW_HEADERS = 'Access-Control-Allow-Headers';
    public const ACCESS_CONTROL_ALLOW_CREDENTIALS = 'Access-Control-Allow-Credentials';
    public const ACCESS_CONTROL_MAX_AGE = 'Access-Control-Max-Age';
}
