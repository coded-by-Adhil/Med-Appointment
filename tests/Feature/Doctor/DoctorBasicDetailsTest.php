<?php

use App\Enums\UserRole;
use App\Models\DoctorLanguage;
use App\Models\DoctorMembership;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Valid "Basic Details" form data, with optional overrides.
 *
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function basicDetails(array $overrides = []): array
{
    return array_merge([
        'first_name' => 'Asha',
        'last_name' => 'Menon',
        'display_name' => 'Asha Menon',
        'designation' => 'Senior Cardiologist',
        'phone' => '+91 98765 43210',
        'email' => 'asha.menon@example.test',
        'languages' => 'English,Malayalam, Hindi ,english',
        'memberships' => [
            ['title' => 'Indian Medical Association', 'about' => 'Life member since 2015'],
            ['title' => '', 'about' => ''],
            ['title' => 'Cardiological Society of India', 'about' => ''],
        ],
    ], $overrides);
}

beforeEach(function () {
    Storage::fake('public');
    $this->doctor = User::factory()->doctor()->create();
});

test('the page shows the doctor\'s saved details', function () {
    $this->doctor->update(['display_name' => 'Dr Saved Name', 'designation' => 'Surgeon']);
    $this->doctor->languages()->createMany([['language' => 'English'], ['language' => 'Tamil']]);
    $this->doctor->memberships()->create(['title' => 'Saved Membership', 'about' => 'Saved about']);

    $this->actingAs($this->doctor)
        ->get(route('doctor.profile'))
        ->assertOk()
        ->assertSee('action="'.route('doctor.profile.update').'"', false)
        ->assertSee('value="'.$this->doctor->first_name.'"', false)
        ->assertSee('value="Dr Saved Name"', false)
        ->assertSee('value="Surgeon"', false)
        ->assertSee('value="'.$this->doctor->email.'"', false)
        ->assertSee('value="English,Tamil"', false)
        ->assertSee('value="Saved Membership"', false)
        ->assertSee('value="Saved about"', false);
});

test('a doctor can save basic details, languages and memberships', function () {
    $this->actingAs($this->doctor)
        ->post(route('doctor.profile.update'), basicDetails())
        ->assertRedirect(route('doctor.profile'))
        ->assertSessionHasNoErrors()
        ->assertSessionHas('success');

    $doctor = $this->doctor->fresh();
    expect($doctor->only(['first_name', 'last_name', 'display_name', 'designation', 'phone', 'email']))->toBe([
        'first_name' => 'Asha',
        'last_name' => 'Menon',
        'display_name' => 'Asha Menon',
        'designation' => 'Senior Cardiologist',
        'phone' => '+91 98765 43210',
        'email' => 'asha.menon@example.test',
    ]);
    expect($doctor->role)->toBe(UserRole::Doctor);

    // Trimmed, empty and duplicate languages dropped; stored against this doctor.
    expect($doctor->languages->pluck('language')->all())->toBe(['English', 'Malayalam', 'Hindi']);
    expect(DoctorLanguage::where('user_id', $doctor->id)->count())->toBe(3);

    // The completely empty membership row is ignored.
    expect($doctor->memberships->map->only(['title', 'about'])->all())->toBe([
        ['title' => 'Indian Medical Association', 'about' => 'Life member since 2015'],
        ['title' => 'Cardiological Society of India', 'about' => null],
    ]);

    $this->get(route('doctor.profile'))->assertSee('Profile updated successfully.');
});

test('saving again replaces languages and memberships instead of duplicating them', function () {
    $this->actingAs($this->doctor)->post(route('doctor.profile.update'), basicDetails());
    $this->post(route('doctor.profile.update'), basicDetails([
        'languages' => 'Arabic',
        'memberships' => [['title' => 'Only One', 'about' => 'x']],
    ]))->assertSessionHasNoErrors();

    $doctor = $this->doctor->fresh();
    expect($doctor->languages->pluck('language')->all())->toBe(['Arabic'])
        ->and($doctor->memberships->pluck('title')->all())->toBe(['Only One']);

    $this->post(route('doctor.profile.update'), basicDetails(['memberships' => []]))->assertSessionHasNoErrors();
    expect($this->doctor->fresh()->memberships)->toHaveCount(0);
});

test('saving never touches another doctor\'s languages or memberships', function () {
    $other = User::factory()->doctor()->create();
    $other->languages()->create(['language' => 'French']);
    $other->memberships()->create(['title' => 'Other Membership']);

    $this->actingAs($this->doctor)->post(route('doctor.profile.update'), basicDetails([
        'user_id' => $other->id,
        'memberships' => [['title' => 'Mine', 'about' => '', 'user_id' => $other->id]],
    ]))->assertSessionHasNoErrors();

    expect($other->fresh()->languages->pluck('language')->all())->toBe(['French'])
        ->and($other->fresh()->memberships->pluck('title')->all())->toBe(['Other Membership'])
        ->and(DoctorMembership::where('title', 'Mine')->value('user_id'))->toBe($this->doctor->id);
});

test('the form cannot change the user role', function () {
    $this->actingAs($this->doctor)
        ->post(route('doctor.profile.update'), basicDetails(['role' => UserRole::Patient->value]))
        ->assertSessionHasNoErrors();

    expect($this->doctor->fresh()->role)->toBe(UserRole::Doctor);
});

test('required fields are validated and nothing is saved', function () {
    $before = $this->doctor->fresh()->toArray();

    $this->actingAs($this->doctor)
        ->from(route('doctor.profile'))
        ->post(route('doctor.profile.update'), [
            'first_name' => '', 'last_name' => '', 'display_name' => '', 'designation' => '',
            'phone' => '', 'email' => 'not-an-email', 'languages' => ' , ',
            'memberships' => [['title' => '', 'about' => 'About without a title']],
        ])
        ->assertRedirect(route('doctor.profile'))
        ->assertSessionHasErrors([
            'first_name', 'last_name', 'display_name', 'designation', 'phone', 'email',
            'languages', 'memberships.0.title',
        ]);

    expect($this->doctor->fresh()->toArray())->toBe($before)
        ->and($this->doctor->languages()->count())->toBe(0)
        ->and($this->doctor->memberships()->count())->toBe(0);
});

test('a failed save keeps what the doctor typed on the page', function () {
    $this->actingAs($this->doctor)
        ->from(route('doctor.profile'))
        ->followingRedirects()
        ->post(route('doctor.profile.update'), basicDetails([
            'first_name' => '',
            'designation' => 'Typed Designation',
            'languages' => 'English,Urdu',
            'memberships' => [['title' => '', 'about' => 'Typed about']],
        ]))
        ->assertOk()
        ->assertSee('Please fix the highlighted fields below.')
        ->assertSee('value="Typed Designation"', false)
        ->assertSee('value="English,Urdu"', false)
        ->assertSee('value="Typed about"', false)
        ->assertSee('The membership title field is required.');
});

test('email and phone must not belong to another user, but the doctor can keep their own', function () {
    $other = User::factory()->create(['email' => 'taken@example.test', 'phone' => '9999999999']);

    $this->actingAs($this->doctor)
        ->post(route('doctor.profile.update'), basicDetails(['email' => 'taken@example.test', 'phone' => '9999999999']))
        ->assertSessionHasErrors(['email', 'phone']);

    $this->post(route('doctor.profile.update'), basicDetails([
        'email' => $this->doctor->email,
        'phone' => $this->doctor->phone,
    ]))->assertSessionHasNoErrors();
});

test('phone numbers must look like phone numbers', function () {
    $this->actingAs($this->doctor)
        ->post(route('doctor.profile.update'), basicDetails(['phone' => 'call me maybe']))
        ->assertSessionHasErrors('phone');
});

test('a doctor can upload, replace and remove the profile photo', function () {
    $this->actingAs($this->doctor)->post(route('doctor.profile.update'), basicDetails([
        'photo' => UploadedFile::fake()->image('first.jpg', 300, 300),
    ]))->assertSessionHasNoErrors();

    $first = $this->doctor->fresh()->profile_photo;
    expect($first)->toStartWith('doctor-photos/');
    Storage::disk('public')->assertExists($first);

    // The new photo shows on the page, the sidebar and the header.
    $html = $this->get(route('doctor.profile'))->getContent();
    expect(substr_count($html, asset('storage/'.$first)))->toBe(4);

    $this->post(route('doctor.profile.update'), basicDetails([
        'photo' => UploadedFile::fake()->image('second.png', 300, 300),
    ]))->assertSessionHasNoErrors();

    $second = $this->doctor->fresh()->profile_photo;
    expect($second)->not->toBe($first);
    Storage::disk('public')->assertExists($second);
    Storage::disk('public')->assertMissing($first);

    $this->post(route('doctor.profile.update'), basicDetails(['remove_photo' => '1']))->assertSessionHasNoErrors();

    expect($this->doctor->fresh()->profile_photo)->toBeNull();
    Storage::disk('public')->assertMissing($second);
});

test('saving without a new photo keeps the current one', function () {
    $this->actingAs($this->doctor)->post(route('doctor.profile.update'), basicDetails([
        'photo' => UploadedFile::fake()->image('keep.jpg'),
    ]));
    $photo = $this->doctor->fresh()->profile_photo;

    $this->post(route('doctor.profile.update'), basicDetails(['remove_photo' => '0']))->assertSessionHasNoErrors();

    expect($this->doctor->fresh()->profile_photo)->toBe($photo);
    Storage::disk('public')->assertExists($photo);
});

test('the profile photo must be a jpg, png or webp image below 4 MB', function (UploadedFile $file) {
    $this->actingAs($this->doctor)
        ->post(route('doctor.profile.update'), basicDetails(['photo' => $file]))
        ->assertSessionHasErrors('photo');

    expect($this->doctor->fresh()->profile_photo)->toBeNull();
    expect(Storage::disk('public')->allFiles())->toBe([]);
})->with([
    'too large' => fn () => UploadedFile::fake()->image('big.jpg')->size(4097),
    'svg' => fn () => UploadedFile::fake()->create('logo.svg', 10, 'image/svg+xml'),
    'pdf' => fn () => UploadedFile::fake()->create('cv.pdf', 10, 'application/pdf'),
]);

test('patients and guests cannot save a doctor profile', function () {
    $patient = User::factory()->create();

    $this->actingAs($patient)
        ->post(route('doctor.profile.update'), basicDetails())
        ->assertRedirect(route('dashboard'));
    expect($patient->fresh()->first_name)->not->toBe('Asha');

    auth()->logout();
    $this->post(route('doctor.profile.update'), basicDetails())->assertRedirect(route('login'));
    expect(DoctorLanguage::count())->toBe(0);
});
