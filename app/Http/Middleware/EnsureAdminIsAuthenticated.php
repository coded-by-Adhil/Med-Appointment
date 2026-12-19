<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminIsAuthenticated
{
    /**
     * Only a logged-in admin (admin guard, admins table) may continue.
     * Guests, patients and doctors are sent to the admin login page.
     *
     * Usage: ->middleware('admin')
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::guard('admin')->check()) {
            return redirect()->route('agent.login');
        }

        return $next($request);
    }
}
