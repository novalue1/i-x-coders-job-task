<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Enums\UserRoleEnum;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($this->isGuest()) {
            return redirect()->route('cms.login');
        }

        if (!$this->isAdmin()) {
            abort(Response::HTTP_FORBIDDEN, 'Access denied. Admin privileges required.');
        }

        return $next($request);
    }

    private function isGuest(): bool
    {
        return !Auth::check();
    }

    private function isAdmin(): bool
    {
        $user = Auth::user();

        if (!$user || !UserRoleEnum::isValid($user->role)) {
            return false;
        }

        $roleEnum = UserRoleEnum::fromValue($user->role);

        return $roleEnum?->isAdmin() ?? false;
    }
}
