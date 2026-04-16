<?php

namespace App\Http\Controllers\Executive;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\SecurityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Show the custom login form.
     */
    public function showLogin()
    {
        return view('executive.auth.login');
    }

    /**
     * Handle the manual authentication attempt.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $this->ensureIsNotRateLimited($request);

        // 1. Resolve fingerprints (Shared logic with Filament)
        $securityService = app(SecurityService::class);
        $deviceData = $securityService->resolveDeviceSignal($request->all());

        /** @var User|null $user */
        $user = User::query()->where('email', $credentials['email'])->first();

        // 2. Validate Executive Access + Device
        if ($user && ! $user->canAccessExecutivePanel()) {
             $this->incrementRateLimit($request);
             throw ValidationException::withMessages([
                 'email' => 'Acceso ejecutivo no autorizado.',
             ]);
        }

        if ($user && ! $securityService->validateDeviceAccess($user, $deviceData)) {
            $this->incrementRateLimit($request);
            throw ValidationException::withMessages([
                'email' => 'Acceso denegado desde este dispositivo.',
            ]);
        }

        // 3. Attempt Login
        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            $this->incrementRateLimit($request);
            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        // 4. Record successful login (Shared logic)
        $securityService->recordLoginAttempt($user, $deviceData);

        RateLimiter::clear($this->rateLimitKey($request));
        $request->session()->regenerate();

        return redirect()->intended(route('executive.dashboard'));
    }

    /**
     * Log the user out of the manual session.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('executive.login');
    }

    protected function ensureIsNotRateLimited(Request $request): void
    {
        if (! RateLimiter::tooManyAttempts($this->rateLimitKey($request), 5)) {
            return;
        }

        throw ValidationException::withMessages([
            'email' => 'Demasiados intentos. Intente más tarde.',
        ]);
    }

    protected function incrementRateLimit(Request $request): void
    {
        RateLimiter::hit($this->rateLimitKey($request), 300);
    }

    protected function rateLimitKey(Request $request): string
    {
        return Str::transliterate(Str::lower((string) $request->input('email')) . '|' . $request->ip() . '|executive');
    }
}
