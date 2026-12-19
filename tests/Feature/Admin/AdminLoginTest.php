<?php

use App\Models\Admin;
use App\Models\User;
use Database\Seeders\AdminSeeder;

test('admin login page renders', function () {
    $this->get('/agent/login')
        ->assertOk()
        ->assertSee('action="'.route('agent.login.submit').'"', false)
        ->assertSee('type="password"', false);
});

test('admin can log in and is sent to the agent dashboard', function () {
    $admin = Admin::factory()->create(['first_name' => 'Ryan', 'last_name' => 'Taylor']);

    $this->post('/agent/login', ['email' => $admin->email, 'password' => 'password'])
        ->assertRedirect(route('agent.dashboard'));

    $this->assertAuthenticatedAs($admin, 'admin');
    $this->assertGuest('web');

    $this->get('/agent/dashboard')
        ->assertOk()
        ->assertSee('Ryan Taylor')
        ->assertSee('action="'.route('agent.logout').'"', false);
});

test('admin login requires a valid email and a password', function () {
    $this->post('/agent/login', ['email' => '', 'password' => ''])
        ->assertSessionHasErrors(['email', 'password']);

    $this->post('/agent/login', ['email' => 'not-an-email', 'password' => 'x'])
        ->assertSessionHasErrors('email');

    $this->assertGuest('admin');
});

test('admin login fails with a wrong password or unknown email', function () {
    $admin = Admin::factory()->create();

    $this->post('/agent/login', ['email' => $admin->email, 'password' => 'wrong-password'])
        ->assertSessionHasErrors(['email' => 'These credentials do not match our records.']);

    $this->post('/agent/login', ['email' => 'nobody@example.com', 'password' => 'password'])
        ->assertSessionHasErrors(['email' => 'These credentials do not match our records.']);

    $this->assertGuest('admin');
});

test('patients and doctors cannot log in on the admin login page', function () {
    $patient = User::factory()->create();
    $doctor = User::factory()->doctor()->create();

    foreach ([$patient, $doctor] as $user) {
        $this->post('/agent/login', ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');
    }

    $this->assertGuest('admin');
});

test('guests cannot open the admin dashboards', function () {
    $this->get('/agent/dashboard')->assertRedirect(route('agent.login'));
    $this->get('/admin/dashboard')->assertRedirect(route('agent.login'));
});

test('logged in patients and doctors cannot open the admin dashboard', function () {
    $this->actingAs(User::factory()->create())
        ->get('/agent/dashboard')
        ->assertRedirect(route('agent.login'));

    $this->actingAs(User::factory()->doctor()->create())
        ->get('/agent/dashboard')
        ->assertRedirect(route('agent.login'));
});

test('a logged in admin is not a patient or doctor', function () {
    // Log in through the real form (actingAs(..., 'admin') would switch the
    // default guard for the whole test, which never happens in a real request).
    $admin = Admin::factory()->create();
    $this->post('/agent/login', ['email' => $admin->email, 'password' => 'password'])
        ->assertRedirect(route('agent.dashboard'));

    $this->get('/dashboard')->assertRedirect(route('login'));
    $this->get('/doctor/dashboard')->assertRedirect(route('login'));
});

test('a logged in admin opening the admin login page goes to the dashboard', function () {
    $this->actingAs(Admin::factory()->create(), 'admin')
        ->get('/agent/login')
        ->assertRedirect(route('agent.dashboard'));
});

test('admin can log out and is sent back to the admin login page', function () {
    $this->actingAs(Admin::factory()->create(), 'admin')
        ->post('/agent/logout')
        ->assertRedirect(route('agent.login'));

    $this->assertGuest('admin');
    $this->get('/agent/dashboard')->assertRedirect(route('agent.login'));
});

test('admin login is locked after too many failed attempts', function () {
    $admin = Admin::factory()->create();

    foreach (range(1, 5) as $attempt) {
        $this->post('/agent/login', ['email' => $admin->email, 'password' => 'wrong']);
    }

    $this->post('/agent/login', ['email' => $admin->email, 'password' => 'password'])
        ->assertSessionHasErrors('email');

    $this->assertGuest('admin');
});

test('the admin seeder creates one admin who can log in, and can run twice', function () {
    $this->seed(AdminSeeder::class);
    $this->seed(AdminSeeder::class);

    expect(Admin::where('email', 'admin@medappointment.test')->count())->toBe(1);

    $this->post('/agent/login', ['email' => 'admin@medappointment.test', 'password' => 'Admin@12345'])
        ->assertRedirect(route('agent.dashboard'));

    $this->assertAuthenticated('admin');
});
