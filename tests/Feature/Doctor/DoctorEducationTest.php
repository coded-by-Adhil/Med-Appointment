<?php

use App\Models\DoctorEducation;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * One valid education entry as the form sends it, with optional overrides.
 *
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function educationRow(array $overrides = []): array
{
    return array_merge([
        'institution' => 'Government Medical College',
        'course' => 'MBBS',
        'start_date' => '01/08/2010',
        'end_date' => '28/02/2016',
        'description' => 'Bachelor of Medicine and Bachelor of Surgery.',
    ], $overrides);
}

/**
 * Attributes for creating a DoctorEducation directly.
 *
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function educationRowForDb(array $overrides = []): array
{
    return array_merge([
        'institution' => 'Government Medical College',
        'course' => 'MBBS',
        'start_date' => '2010-08-01',
        'end_date' => '2016-02-28',
        'description' => 'Bachelor of Medicine.',
    ], $overrides);
}

beforeEach(function () {
    Storage::fake('public');
    Carbon::setTestNow('2026-12-26 10:00:00');
    $this->doctor = User::factory()->doctor()->create();
});

afterEach(fn () => Carbon::setTestNow());

test('the page shows one blank entry when the doctor has no education', function () {
    $this->actingAs($this->doctor)
        ->get(route('doctor.education'))
        ->assertOk()
        ->assertSee('action="'.route('doctor.education.update').'"', false)
        ->assertSee('New Education')
        ->assertSee('name="educations[0][institution]"', false)
        ->assertDontSee('name="educations[0][id]"', false);
});

test('a doctor can add education', function () {
    $this->actingAs($this->doctor)
        ->post(route('doctor.education.update'), ['educations' => [
            educationRow(),
            educationRow([
                'institution' => 'AIIMS', 'course' => 'MD General Medicine',
                'start_date' => '01/07/2025', 'end_date' => '30/06/2028', // still studying
                'description' => 'Postgraduate residency.',
            ]),
            ['institution' => '', 'course' => '', 'start_date' => '', 'end_date' => '', 'description' => ''],
        ]])
        ->assertRedirect(route('doctor.education'))
        ->assertSessionHasNoErrors()
        ->assertSessionHas('success', 'Education updated successfully.');

    $educations = $this->doctor->fresh()->educations;
    expect($educations)->toHaveCount(2);

    // Most recently finished first.
    [$md, $mbbs] = [$educations[0], $educations[1]];
    expect($md->course)->toBe('MD General Medicine')
        ->and($md->end_date->toDateString())->toBe('2028-06-30')
        ->and($md->durationLabel())->toBe('2 Years 11 Months');

    expect($mbbs->only(['institution', 'course', 'description']))->toBe([
        'institution' => 'Government Medical College',
        'course' => 'MBBS',
        'description' => 'Bachelor of Medicine and Bachelor of Surgery.',
    ])
        ->and($mbbs->start_date->toDateString())->toBe('2010-08-01')
        ->and($mbbs->end_date->toDateString())->toBe('2016-02-28')
        ->and($mbbs->user_id)->toBe($this->doctor->id)
        ->and($mbbs->durationLabel())->toBe('5 Years 6 Months');
});

test('the page shows saved education, most recent first, with the worked-out years', function () {
    $this->doctor->educations()->create(educationRowForDb());
    $this->doctor->educations()->create(educationRowForDb([
        'institution' => 'AIIMS', 'course' => 'MD', 'start_date' => '2017-01-01', 'end_date' => '2019-12-31',
    ]));

    $this->actingAs($this->doctor)
        ->get(route('doctor.education'))
        ->assertOk()
        ->assertSeeInOrder(['MD, AIIMS (Jan 2017 - Dec 2019)', 'MBBS, Government Medical College (Aug 2010 - Feb 2016)'])
        ->assertSee('value="01/08/2010"', false)
        ->assertSee('value="5 Years 6 Months"', false)
        ->assertSee('value="2 Years 11 Months"', false);
});

test('saving updates existing entries, keeps their logo, and deletes removed ones', function () {
    $keep = $this->doctor->educations()->create(educationRowForDb(['course' => 'Keep Me']));
    $keep->forceFill(['institution_logo' => UploadedFile::fake()->image('keep.png')->store('doctor-education-logos', 'public')])->save();
    $remove = $this->doctor->educations()->create(educationRowForDb(['course' => 'Remove Me']));
    $remove->forceFill(['institution_logo' => UploadedFile::fake()->image('remove.png')->store('doctor-education-logos', 'public')])->save();

    $this->actingAs($this->doctor)
        ->post(route('doctor.education.update'), ['educations' => [
            educationRow(['id' => (string) $keep->id, 'course' => 'Kept And Renamed']),
        ]])
        ->assertSessionHasNoErrors();

    expect(DoctorEducation::find($remove->id))->toBeNull();
    Storage::disk('public')->assertMissing($remove->institution_logo);

    $kept = $keep->fresh();
    expect($kept->course)->toBe('Kept And Renamed')
        ->and($kept->institution_logo)->toBe($keep->institution_logo);
    Storage::disk('public')->assertExists($keep->institution_logo);
});

test('a doctor can upload, replace and remove an institution logo', function () {
    $this->actingAs($this->doctor)->post(route('doctor.education.update'), ['educations' => [
        educationRow(['logo' => UploadedFile::fake()->image('logo1.png', 200, 200)]),
    ]])->assertSessionHasNoErrors();

    $education = $this->doctor->educations()->first();
    $first = $education->institution_logo;
    expect($first)->toStartWith('doctor-education-logos/');
    Storage::disk('public')->assertExists($first);
    $this->get(route('doctor.education'))->assertSee(asset('storage/'.$first), false);

    $this->post(route('doctor.education.update'), ['educations' => [
        educationRow(['id' => (string) $education->id, 'logo' => UploadedFile::fake()->image('logo2.jpg')]),
    ]])->assertSessionHasNoErrors();

    $second = $education->fresh()->institution_logo;
    expect($second)->not->toBe($first);
    Storage::disk('public')->assertMissing($first);
    Storage::disk('public')->assertExists($second);

    $this->post(route('doctor.education.update'), ['educations' => [
        educationRow(['id' => (string) $education->id, 'remove_logo' => '1']),
    ]])->assertSessionHasNoErrors();

    expect($education->fresh()->institution_logo)->toBeNull();
    Storage::disk('public')->assertMissing($second);
});

test('saving an empty list deletes all of the doctor\'s education', function () {
    $this->doctor->educations()->create(educationRowForDb());

    $this->actingAs($this->doctor)
        ->post(route('doctor.education.update'), [])
        ->assertSessionHasNoErrors();

    expect($this->doctor->educations()->count())->toBe(0);
});

test('required fields and dates are validated, and nothing is saved', function (array $row, array $errors) {
    $existing = $this->doctor->educations()->create(educationRowForDb(['course' => 'Untouched']));

    $this->actingAs($this->doctor)
        ->from(route('doctor.education'))
        ->post(route('doctor.education.update'), ['educations' => [
            educationRow(['id' => (string) $existing->id, 'course' => 'Changed']),
            educationRow($row),
        ]])
        ->assertRedirect(route('doctor.education'))
        ->assertSessionHasErrors(array_map(fn ($field) => "educations.1.$field", $errors));

    expect($this->doctor->educations()->pluck('course')->all())->toBe(['Untouched']);
})->with([
    // A completely empty new entry is skipped, so one field is left filled in.
    'missing required fields' => [
        ['institution' => '', 'course' => '', 'start_date' => '', 'end_date' => ''],
        ['institution', 'course', 'start_date', 'end_date'],
    ],
    'missing description' => [['description' => ''], ['description']],
    'end date before start date' => [['start_date' => '10/05/2012', 'end_date' => '09/05/2012'], ['end_date']],
    'start date in the future' => [['start_date' => '01/01/2027', 'end_date' => '01/01/2030'], ['start_date']],
    'wrong date format' => [['start_date' => '2010-08-01', 'end_date' => '31/02/2016'], ['start_date', 'end_date']],
    'text too long' => [['institution' => str_repeat('a', 151), 'description' => str_repeat('a', 2001)], ['institution', 'description']],
    'logo not an image' => [['logo' => UploadedFile::fake()->create('logo.pdf', 10, 'application/pdf')], ['logo']],
    'logo too large' => [['logo' => UploadedFile::fake()->image('logo.jpg')->size(4097)], ['logo']],
]);

test('a failed save shows the error and keeps what was typed', function () {
    $this->actingAs($this->doctor)
        ->from(route('doctor.education'))
        ->followingRedirects()
        ->post(route('doctor.education.update'), ['educations' => [
            5 => educationRow(['course' => 'Typed Course', 'start_date' => '10/05/2012', 'end_date' => '09/05/2012']),
        ]])
        ->assertOk()
        ->assertSee('Please fix the highlighted fields below.')
        ->assertSee('value="Typed Course"', false)
        ->assertSee('name="educations[5][course]"', false)
        ->assertSee('The end date must be on or after the start date.');
});

test('a doctor cannot change or delete another doctor\'s education', function () {
    $other = User::factory()->doctor()->create();
    $theirs = $other->educations()->create(educationRowForDb(['course' => 'Their Course']));

    $this->actingAs($this->doctor)
        ->post(route('doctor.education.update'), ['educations' => [
            educationRow(['id' => (string) $theirs->id, 'course' => 'Hijacked']),
        ]])
        ->assertSessionHasErrors('educations.0.id');

    $this->post(route('doctor.education.update'), ['educations' => [educationRow()]])->assertSessionHasNoErrors();

    expect($theirs->fresh()->course)->toBe('Their Course')
        ->and($other->educations()->count())->toBe(1)
        ->and($this->doctor->educations()->count())->toBe(1);
});

test('patients and guests cannot save education', function () {
    $patient = User::factory()->create();

    $this->actingAs($patient)
        ->post(route('doctor.education.update'), ['educations' => [educationRow()]])
        ->assertRedirect(route('dashboard'));

    auth()->logout();
    $this->post(route('doctor.education.update'), ['educations' => [educationRow()]])
        ->assertRedirect(route('login'));

    expect(DoctorEducation::count())->toBe(0);
});
