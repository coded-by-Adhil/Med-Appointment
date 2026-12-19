<?php

use App\Enums\UserRole;
use App\Models\User;

test('registration screen can be rendered', function () {
    $this->get('/register')
        ->assertOk()
        ->assertSee('Patient Signup');
});

test('new patients can register and land on the patient dashboard', function () {
    $response = $this->post('/register', [
        'phone' => '+91 98765 43210',
        'first_name' => 'Hendrita',
        'last_name' => 'Hayes',
        'email' => 'hendrita@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
        'terms' => '1',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));

    $patient = User::where('email', 'hendrita@example.com')->firstOrFail();
    expect($patient->role)->toBe(UserRole::Patient)
        ->and($patient->first_name)->toBe('Hendrita')
        ->and($patient->last_name)->toBe('Hayes')
        ->and($patient->phone)->toBe('+91 98765 43210');

    $this->get('/dashboard')->assertOk()->assertSee('Dashboard')->assertSee('Hendrita Hayes');
});

test('patients must accept the terms to register', function () {
    $this->post('/register', [
        'phone' => '9876543210',
        'first_name' => 'No',
        'last_name' => 'Terms',
        'email' => 'noterms@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
    ])->assertSessionHasErrors('terms');

    $this->assertGuest();
});

test('patient registration rejects duplicate email and phone and a mismatched password', function () {
    User::factory()->create(['email' => 'taken@example.com', 'phone' => '9999999999']);

    $this->post('/register', [
        'phone' => '9999999999',
        'first_name' => 'Some',
        'last_name' => 'One',
        'email' => 'taken@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'Different123!',
        'terms' => '1',
    ])->assertSessionHasErrors(['phone', 'email', 'password']);

    $this->assertGuest();
});
