<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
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

        // $role is the name used in the route ("patient" / "doctor"); the
        // database stores the matching number (1 / 2) via App\Enums\UserRole.
        if ($user->role !== UserRole::fromName($role)) {
            return redirect()->route($user->dashboardRoute())
                ->with('error', 'You do not have access to that page.');
        }

        return $next($request);
    }
}
