<?php
declare(strict_types=1);


namespace App\Http\Requests\Api;

use App\Http\Requests\BaseRequest;

abstract class BaseApiRequest extends BaseRequest
{
    public function expectsJson(): bool
    {
        return true;
    }
}