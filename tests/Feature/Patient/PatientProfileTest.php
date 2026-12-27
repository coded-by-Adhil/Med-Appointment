<?php

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * The form as the patient fills it in, with optional overrides.
 *
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function patientForm(array $overrides = []): array
{
    return array_merge([
        'first_name' => 'Asha', 'last_name' => 'Nair', 'date_of_birth' => '15/08/1995',
        'phone' => '+91 98765 43210', 'email' => 'asha@example.com', 'blood_group' => 'O+',
        'address' => '12 Beach Road', 'city' => 'Kochi', 'state' => 'Kerala',
        'country' => 'India', 'pincode' => '682001',
    ], $overrides);
}

beforeEach(function () {
    Storage::fake('public');
    $this->patient = User::factory()->create(['first_name' => 'Old', 'last_name' => 'Name']);
});

test('the page works for a new patient with an empty profile', function () {
    $patient = User::factory()->create(['last_name' => null, 'phone' => null]);

    $this->actingAs($patient)->get(route('patient.setting'))
        ->assertOk()
        ->assertSee('value="'.$patient->first_name.'"', false)
        ->assertSee('value="'.$patient->email.'"', false);
});

test('a patient saves their profile and sees it on the page', function () {
    $other = User::factory()->create();
    $before = $other->fresh()->toArray();

    $this->actingAs($this->patient)
        ->post(route('patient.setting.update'), patientForm(['email' => 'Asha@Example.com']))
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('patient.setting'))
        ->assertSessionHas('success');

    $saved = $this->patient->fresh();
    expect($saved->only(['first_name', 'last_name', 'phone', 'email', 'blood_group', 'address', 'city', 'state', 'country', 'pincode']))
        ->toBe(collect(patientForm())->except('date_of_birth')->all())
        ->and($saved->date_of_birth->format('Y-m-d'))->toBe('1995-08-15')
        ->and($other->fresh()->toArray())->toBe($before);

    $this->get(route('patient.setting'))->assertOk()
        ->assertSee('value="15/08/1995"', false)
        ->assertSee('value="Kochi"', false)
        ->assertSee('<option value="O+" selected', false);
});

test('saving again with the same phone and email is allowed', function () {
    $this->actingAs($this->patient)->post(route('patient.setting.update'), patientForm())->assertSessionHasNoErrors();
    $this->post(route('patient.setting.update'), patientForm())->assertSessionHasNoErrors();
});

test('role and password cannot be changed through this form', function () {
    $password = $this->patient->password;

    $this->actingAs($this->patient)
        ->post(route('patient.setting.update'), patientForm(['role' => 2, 'password' => 'hacked-123']));

    expect($this->patient->fresh()->isPatient())->toBeTrue()
        ->and($this->patient->fresh()->password)->toBe($password);
});

test('invalid input shows an error and saves nothing', function (string $field, mixed $value) {
    User::factory()->create(['email' => 'taken@example.com', 'phone' => '9999999999']);

    $this->actingAs($this->patient)
        ->from(route('patient.setting'))
        ->followingRedirects()
        ->post(route('patient.setting.update'), patientForm([$field => $value]))
        ->assertOk()
        ->assertSee('Your profile was not saved.');

    expect($this->patient->fresh()->first_name)->toBe('Old');
})->with([
    ['first_name', ''], ['last_name', ''], ['date_of_birth', ''], ['phone', ''], ['email', ''],
    ['blood_group', ''], ['address', ''], ['city', ''], ['state', ''], ['country', ''], ['pincode', ''],
    ['first_name', str_repeat('a', 101)],
    ['date_of_birth', 'abc'], ['date_of_birth', '31/02/2000'], ['date_of_birth', '01/01/2999'], ['date_of_birth', '01/01/1800'],
    ['phone', 'call me'], ['phone', '9999999999'],
    ['email', 'not-an-email'], ['email', 'TAKEN@example.com'],
    ['blood_group', 'Z+'], ['pincode', '!!'],
]);

test('a photo can be uploaded, replaced and removed', function () {
    $this->actingAs($this->patient)
        ->post(route('patient.setting.update'), patientForm(['photo' => UploadedFile::fake()->image('a.jpg')]))
        ->assertSessionHasNoErrors();
    $first = $this->patient->fresh()->profile_photo;
    Storage::disk('public')->assertExists($first);
    $this->get(route('patient.setting'))->assertSee('storage/'.$first);

    // Saving without choosing a file keeps the photo.
    $this->post(route('patient.setting.update'), patientForm());
    expect($this->patient->fresh()->profile_photo)->toBe($first);

    $this->post(route('patient.setting.update'), patientForm(['photo' => UploadedFile::fake()->image('b.png')]));
    $second = $this->patient->fresh()->profile_photo;
    Storage::disk('public')->assertMissing($first);
    Storage::disk('public')->assertExists($second);

    $this->post(route('patient.setting.update'), patientForm(['remove_photo' => '1']));
    expect($this->patient->fresh()->profile_photo)->toBeNull();
    Storage::disk('public')->assertMissing($second);
});

test('a wrong or oversized file is rejected', function (UploadedFile $file) {
    $this->actingAs($this->patient)
        ->post(route('patient.setting.update'), patientForm(['photo' => $file]))
        ->assertSessionHasErrors('photo');

    expect(Storage::disk('public')->allFiles())->toBeEmpty();
})->with([
    'pdf' => fn () => UploadedFile::fake()->create('a.pdf', 10, 'application/pdf'),
    'svg' => fn () => UploadedFile::fake()->create('a.svg', 10, 'image/svg+xml'),
    'too big' => fn () => UploadedFile::fake()->image('big.jpg')->size(5000),
]);

test('doctors and guests cannot use the patient profile', function () {
    $doctor = User::factory()->doctor()->create();

    $this->actingAs($doctor)->get(route('patient.setting'))->assertRedirect(route('doctor.dashboard'));
    $this->post(route('patient.setting.update'), patientForm())->assertRedirect(route('doctor.dashboard'));

    auth()->logout();
    $this->get(route('patient.setting'))->assertRedirect(route('login'));
    $this->post(route('patient.setting.update'), patientForm())->assertRedirect(route('login'));
});

test('the dashboard and change password pages still load', function () {
    $this->actingAs($this->patient);
    $this->get(route('dashboard'))->assertOk();
    $this->get(route('patient.change.password'))->assertOk();
});

test('every script and stylesheet on the profile page exists', function () {
    $html = $this->actingAs($this->patient)->get(route('patient.setting'))->getContent();
    preg_match_all('/(?:src|href)="[^"]*?\/(backend\/[^"]+\.(?:js|css))"/', $html, $matches);

    expect($matches[1])->toContain('backend/assets/js/script.js');

    foreach ($matches[1] as $path) {
        expect(file_exists(public_path($path)))->toBeTrue($path);
    }
});
