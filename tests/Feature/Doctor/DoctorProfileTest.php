<?php

use App\Models\Admin;
use App\Models\User;

test('doctor can open the profile settings page', function () {
    $this->actingAs(User::factory()->doctor()->create())
        ->get('/doctor/profile')
        ->assertOk()
        ->assertSee('Profile Settings');
});

test('profile settings links in the sidebar and header go to the doctor profile page', function () {
    $html = $this->actingAs(User::factory()->doctor()->create())
        ->get('/doctor/dashboard')
        ->assertOk()
        ->getContent();

    expect(substr_count($html, 'href="'.route('doctor.profile').'"'))->toBe(2)
        ->and($html)->not->toContain('href="doctor-profile-settings.html"');
});

test('patients cannot open the doctor profile page', function () {
    $this->actingAs(User::factory()->create())
        ->get('/doctor/profile')
        ->assertRedirect(route('dashboard'));
});

test('guests and admins are sent to the login page', function () {
    $this->get('/doctor/profile')->assertRedirect(route('login'));

    $admin = Admin::factory()->create();
    $this->post('/agent/login', ['email' => $admin->email, 'password' => 'password']);
    $this->get('/doctor/profile')->assertRedirect(route('login'));
});
