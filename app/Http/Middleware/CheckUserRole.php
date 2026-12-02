<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckUserRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Check whether user is logged in
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Check user's role
        if (!in_array(Auth::user()->role, $roles)) {
            abort(403, 'Unauthorized Access');
        }

        return $next($request);
    }
}
