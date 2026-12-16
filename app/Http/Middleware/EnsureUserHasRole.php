<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Only let users with the given role through. Anyone else is sent to
     * their own dashboard, so a patient never reaches /doctor/dashboard and a
     * doctor never reaches /dashboard.
     *
     * Usage: ->middleware('role:doctor') or ->middleware('role:patient')
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        if ($user === null) {
            return redirect()->guest(route('login'));
        }

        if ($user->role->value !== $role) {
            return redirect()->route($user->dashboardRoute())
                ->with('error', 'You do not have access to that page.');
        }

        return $next($request);
    }
}
