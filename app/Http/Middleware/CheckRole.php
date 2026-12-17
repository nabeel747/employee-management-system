<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Get the currently logged-in user
        $user = $request->user();

        // Check whether the user has the required role
        if (!$user || $user->role !== $role) {
            abort(403, 'You are not authorized to access this page.');
        }

        // Allow the request to continue
        return $next($request);
    }
}
