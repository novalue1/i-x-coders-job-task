<?php
declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use App\Models\User;
use App\Enums\UserRoleEnum;
use App\Enums\UserStatusEnum;

class AuthController extends BaseWebController
{
    public function showLoginForm(): View
    {
        return view('client.auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        if (Auth::user()->isAdmin()) {
            Auth::logout();
            return back()->withErrors([
                'email' => 'Admin users cannot access client area.',
            ]);
        }

        return redirect()->intended(route('client.dashboard'));
    }

    public function showRegistrationForm(): View
    {
        return view('client.auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $user = User::create([
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'password' => Hash::make($request->validated('password')),
            'role' => UserRoleEnum::USER,
            'status' => UserStatusEnum::ACTIVE,
            'email_verified_at' => now(),
        ]);

        event(new Registered($user));
        Auth::login($user);

        return redirect(route('client.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('client.login');
    }
}
