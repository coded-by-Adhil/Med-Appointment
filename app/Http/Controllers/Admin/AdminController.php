<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminLoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Admin dashboard (only reachable by a logged-in admin).
     */
    public function AdminDashboard(): View
    {
        return view('admin.index');
    }
    // End Method

    /**
     * Show the admin login page. An admin who is already logged in goes
     * straight to the dashboard.
     */
    public function AdminLogin(): View|RedirectResponse
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('agent.dashboard');
        }

        return view('admin.login.admin_login');
    }
    // End Method

    /**
     * Handle the admin login form.
     */
    public function AdminLoginSubmit(AdminLoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // Always the admin dashboard; never a URL remembered from the patient/doctor side.
        return redirect()->route('agent.dashboard');
    }
    // End Method

    /**
     * Log the admin out and return to the admin login page.
     */
    public function AdminLogout(Request $request): RedirectResponse
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('agent.login')->with('status', 'You have been logged out.');
    }
    // End Method


     public function AdminSpcialities(){
        return view('admin.dashboard.spcialities.all_spcialities');
    }
     // End Method
}
