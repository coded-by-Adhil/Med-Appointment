<?php

use App\Enums\UserRole;
use App\Models\User;

test('login page renders with the theme', function () {
    $this->get('/login')
        ->assertOk()
        ->assertSee('Sign in')
        ->assertSee(route('doctor.register'));
});

test('patient login redirects to the patient dashboard', function () {
    $patient = User::factory()->create();

    $this->post('/login', ['email' => $patient->email, 'password' => 'password'])
        ->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticatedAs($patient);
});

test('doctor login redirects to the doctor dashboard', function () {
    $doctor = User::factory()->doctor()->create();

    $this->post('/login', ['email' => $doctor->email, 'password' => 'password'])
        ->assertRedirect(route('doctor.dashboard', absolute: false));

    $this->assertAuthenticatedAs($doctor);
});

test('login fails with a wrong password', function () {
    $patient = User::factory()->create();

    $this->post('/login', ['email' => $patient->email, 'password' => 'wrong-password'])
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('patient can open the patient dashboard', function () {
    $patient = User::factory()->create(['first_name' => 'Hendrita', 'last_name' => 'Hayes']);

    $this->actingAs($patient)
        ->get('/dashboard')
        ->assertOk()
        ->assertSee('patient-sidebar', false)
        ->assertSee('Hendrita Hayes')
        ->assertSee('PT'.str_pad((string) $patient->id, 6, '0', STR_PAD_LEFT))
        ->assertSee('action="'.route('logout').'"', false);
});

test('doctor can open the doctor dashboard', function () {
    $this->actingAs(User::factory()->doctor()->create())
        ->get('/doctor/dashboard')
        ->assertOk();
});

test('patient cannot open the doctor dashboard', function () {
    $this->actingAs(User::factory()->create())
        ->get('/doctor/dashboard')
        ->assertRedirect(route('dashboard'));
});

test('doctor cannot open the patient dashboard', function () {
    $this->actingAs(User::factory()->doctor()->create())
        ->get('/dashboard')
        ->assertRedirect(route('doctor.dashboard'));
});

test('guests are sent to login from both dashboards', function () {
    $this->get('/dashboard')->assertRedirect(route('login'));
    $this->get('/doctor/dashboard')->assertRedirect(route('login'));
});

test('logged in users opening the login page go to their own dashboard', function () {
    $this->actingAs(User::factory()->doctor()->create())
        ->get('/login')
        ->assertRedirect(route('doctor.dashboard'));
});

test('doctor dashboard shows a working logout form', function () {
    $this->actingAs(User::factory()->doctor()->create())
        ->get('/doctor/dashboard')
        ->assertOk()
        ->assertSee('action="'.route('logout').'"', false);
});

test('doctor can log out and is sent to the login page', function () {
    $this->actingAs(User::factory()->doctor()->create())
        ->post('/logout')
        ->assertRedirect(route('login'));

    $this->assertGuest();
    $this->get('/doctor/dashboard')->assertRedirect(route('login'));
});

test('doctor register page renders', function () {
    $this->get('/doctor/register')
        ->assertOk()
        ->assertSee('Doctor Register');
});

test('new doctors can register and land on the doctor dashboard', function () {
    $response = $this->post('/doctor/register', [
        'name' => 'Edalin Hendry',
        'email' => 'edalin@example.com',
        'phone' => '+91 98765 43210',
        'password' => 'Password123!',
    ]);

    $response->assertRedirect(route('doctor.dashboard'));
    $this->assertAuthenticated();

    $doctor = User::where('email', 'edalin@example.com')->firstOrFail();
    expect($doctor->role)->toBe(UserRole::Doctor)
        ->and($doctor->first_name)->toBe('Edalin')
        ->and($doctor->last_name)->toBe('Hendry')
        ->and($doctor->phone)->toBe('+91 98765 43210');
});

test('doctor registration rejects a duplicate email and phone', function () {
    User::factory()->create(['email' => 'taken@example.com', 'phone' => '9999999999']);

    $this->post('/doctor/register', [
        'name' => 'Someone',
        'email' => 'taken@example.com',
        'phone' => '9999999999',
        'password' => 'Password123!',
    ])->assertSessionHasErrors(['email', 'phone']);

    $this->assertGuest();
});

test('roles are stored as numbers: 1 = patient, 2 = doctor', function () {
    $patient = User::factory()->create();
    $doctor = User::factory()->doctor()->create();

    $this->assertDatabaseHas('users', ['id' => $patient->id, 'role' => 1]);
    $this->assertDatabaseHas('users', ['id' => $doctor->id, 'role' => 2]);
    expect($patient->fresh()->role)->toBe(UserRole::Patient)
        ->and($doctor->fresh()->role)->toBe(UserRole::Doctor);
});

test('doctor registration saves role 2', function () {
    $this->post('/doctor/register', [
        'name' => 'Role Check',
        'email' => 'role-doctor@example.com',
        'phone' => '9000000002',
        'password' => 'Password123!',
    ])->assertRedirect(route('doctor.dashboard'));

    $this->assertDatabaseHas('users', ['email' => 'role-doctor@example.com', 'role' => 2]);
});

test('a patient cannot make themselves a doctor by sending a role field', function () {
    $this->post('/register', [
        'phone' => '9000000001',
        'first_name' => 'Sneaky',
        'last_name' => 'Patient',
        'email' => 'sneaky@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
        'terms' => '1',
        'role' => 2,
    ])->assertRedirect(route('dashboard', absolute: false));

    $this->assertDatabaseHas('users', ['email' => 'sneaky@example.com', 'role' => 1]);
});

test('role cannot be mass assigned', function () {
    $user = new User(['first_name' => 'X', 'role' => UserRole::Doctor]);

    expect($user->role)->toBeNull();
});

test('role names resolve to their numbers', function () {
    expect(UserRole::fromName('patient')->value)->toBe(1)
        ->and(UserRole::fromName('Doctor')->value)->toBe(2);

    UserRole::fromName('admin');
})->throws(InvalidArgumentException::class);
