<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class DoctorRegisterController extends Controller
{
    /**
     * Show the doctor registration form.
     */
    public function create(): View
    {
        return view('auth.doctor-register');
    }

    /**
     * Register a new doctor and log them in.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:200'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone' => ['required', 'string', 'regex:/^\+?[0-9\s\-()]{7,20}$/', 'unique:'.User::class],
            'password' => ['required', Rules\Password::defaults()],
        ], [
            'phone.regex' => 'Please enter a valid phone number.',
        ]);

        [$firstName, $lastName] = array_pad(explode(' ', trim($request->name), 2), 2, null);

        $user = new User([
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
        ]);
        $user->role = UserRole::Doctor; // stored as 2; never taken from the request
        $user->save();

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('doctor.dashboard');
    }
}
