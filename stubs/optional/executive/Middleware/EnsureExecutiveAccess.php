<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureExecutiveAccess
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        /** @var User|null $user */
        $user = $request->user();

        // Check if user is authenticated and has the 'canAccessExecutivePanel' permission
        if (! $user || ! $user->canAccessExecutivePanel()) {
            if ($request->expectsJson()) {
                abort(403, 'Acceso ejecutivo no autorizado.');
            }

            return redirect()
                ->guest(route('executive.login'))
                ->with('error', 'No tiene autorización para acceder al panel ejecutivo.');
        }

        return $next($request);
    }
}
