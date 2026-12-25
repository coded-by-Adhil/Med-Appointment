<?php

use App\Models\Admin;
use App\Models\User;

test('doctor can open the profile settings page', function () {
    $this->actingAs(User::factory()->doctor()->create())
        ->get('/doctor/profile')
        ->assertOk()
        ->assertSee('Profile Settings');
});

test('profile settings page shows the profile form and loads its scripts', function () {
    $this->actingAs(User::factory()->doctor()->create())
        ->get('/doctor/profile')
        ->assertOk()
        ->assertSeeInOrder(['Basic Details', 'Profile Image', 'Information', 'Known Languages', 'Memberships', 'Save Changes'])
        ->assertSee('data-role="tagsinput"', false)
        ->assertSee('bootstrap-tagsinput/css/bootstrap-tagsinput.css', false)
        ->assertSee('bootstrap-tagsinput/js/bootstrap-tagsinput.js', false)
        ->assertSee('js/profile-settings.js', false)
        ->assertDontSee('-settings.html"', false)
        ->assertDontSee('action="doctor-profile-settings.html"', false);

    foreach ([
        'backend/assets/plugins/bootstrap-tagsinput/css/bootstrap-tagsinput.css',
        'backend/assets/plugins/bootstrap-tagsinput/js/bootstrap-tagsinput.js',
        'backend/assets/js/profile-settings.js',
    ] as $file) {
        expect(public_path($file))->toBeFile();
    }
});

test('profile settings links in the sidebar and header go to the doctor profile page', function () {
    $html = $this->actingAs(User::factory()->doctor()->create())
        ->get('/doctor/dashboard')
        ->assertOk()
        ->getContent();

    expect(substr_count($html, 'href="'.route('doctor.profile').'"'))->toBe(2)
        ->and($html)->not->toContain('href="doctor-profile-settings.html"');
});

test('only doctors can open the experience, education, clinics and hours pages', function (string $route) {
    $this->actingAs(User::factory()->doctor()->create())->get(route($route))->assertOk();

    $this->actingAs(User::factory()->create())->get(route($route))->assertRedirect(route('dashboard'));

    auth()->logout();
    $this->get(route($route))->assertRedirect(route('login'));
})->with(['doctor.experience', 'doctor.education', 'doctor.clinics', 'doctor.hours']);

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
