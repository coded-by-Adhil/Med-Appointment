<?php

use App\Enums\EmploymentType;
use App\Models\DoctorExperience;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * One valid experience entry, with optional overrides.
 *
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function experienceRow(array $overrides = []): array
{
    return array_merge([
        'title' => 'Consultant Cardiologist',
        'hospital' => 'City Heart Hospital',
        'location' => 'Kochi',
        'employment_type' => (string) EmploymentType::FullTime->value,
        'job_description' => 'Outpatient and inpatient cardiac care.',
        'start_date' => '01/03/2020',
        'end_date' => '31/12/2022',
    ], $overrides);
}

beforeEach(function () {
    Storage::fake('public');
    Carbon::setTestNow('2026-12-26 10:00:00');
    $this->doctor = User::factory()->doctor()->create();
});

afterEach(fn () => Carbon::setTestNow());

test('the page shows one blank entry when the doctor has no experience', function () {
    $this->actingAs($this->doctor)
        ->get(route('doctor.experience'))
        ->assertOk()
        ->assertSee('action="'.route('doctor.experience.update').'"', false)
        ->assertSee('New Experience')
        ->assertSee('name="experiences[0][hospital]"', false)
        ->assertDontSee('name="experiences[0][id]"', false);
});

test('a doctor can add experiences', function () {
    $this->actingAs($this->doctor)
        ->post(route('doctor.experience.update'), ['experiences' => [
            experienceRow(),
            experienceRow([
                'title' => '', 'hospital' => 'Lakeshore Hospital', 'location' => 'Ernakulam',
                'employment_type' => (string) EmploymentType::PartTime->value,
                'start_date' => '15/01/2023', 'end_date' => '', 'is_current' => '1',
            ]),
            ['title' => '', 'hospital' => '', 'location' => '', 'job_description' => '', 'start_date' => '', 'end_date' => ''],
        ]])
        ->assertRedirect(route('doctor.experience'))
        ->assertSessionHasNoErrors()
        ->assertSessionHas('success', 'Experience updated successfully.');

    $experiences = $this->doctor->fresh()->experiences;
    expect($experiences)->toHaveCount(2);

    // Current job first.
    [$current, $past] = [$experiences[0], $experiences[1]];
    expect($current->hospital)->toBe('Lakeshore Hospital')
        ->and($current->title)->toBeNull()
        ->and($current->employment_type)->toBe(EmploymentType::PartTime)
        ->and($current->is_current)->toBeTrue()
        ->and($current->end_date)->toBeNull()
        ->and($current->start_date->toDateString())->toBe('2023-01-15')
        ->and($current->durationLabel())->toBe('3 Years 11 Months');

    expect($past->only(['title', 'hospital', 'location', 'job_description']))->toBe([
        'title' => 'Consultant Cardiologist',
        'hospital' => 'City Heart Hospital',
        'location' => 'Kochi',
        'job_description' => 'Outpatient and inpatient cardiac care.',
    ])
        ->and($past->employment_type)->toBe(EmploymentType::FullTime)
        ->and($past->start_date->toDateString())->toBe('2020-03-01')
        ->and($past->end_date->toDateString())->toBe('2022-12-31')
        ->and($past->user_id)->toBe($this->doctor->id)
        ->and($past->durationLabel())->toBe('2 Years 9 Months');
});

test('the page shows saved experiences, newest first, with the worked-out years', function () {
    $this->doctor->experiences()->create(experienceRowForDb(['hospital' => 'Old Hospital', 'start_date' => '2015-01-01', 'end_date' => '2016-06-30']));
    $this->doctor->experiences()->create(experienceRowForDb(['hospital' => 'New Hospital', 'start_date' => '2024-02-01', 'end_date' => null, 'is_current' => true]));

    $this->actingAs($this->doctor)
        ->get(route('doctor.experience'))
        ->assertOk()
        ->assertSeeInOrder(['New Hospital, Kochi (01 Feb 2024 - Present)', 'Old Hospital, Kochi (01 Jan 2015 - 30 Jun 2016)'])
        ->assertSee('value="01/02/2024"', false)
        ->assertSee('value="2 Years 10 Months"', false)
        ->assertSee('value="1 Year 5 Months"', false)
        ->assertSee('<option value="2" selected>Part Time</option>', false);
});

test('saving updates existing entries, keeps their logo, and deletes removed ones', function () {
    $keep = $this->doctor->experiences()->create(experienceRowForDb(['hospital' => 'Keep Me']));
    $keep->forceFill(['hospital_logo' => UploadedFile::fake()->image('keep.png')->store('doctor-experience-logos', 'public')])->save();
    $remove = $this->doctor->experiences()->create(experienceRowForDb(['hospital' => 'Remove Me']));
    $remove->forceFill(['hospital_logo' => UploadedFile::fake()->image('remove.png')->store('doctor-experience-logos', 'public')])->save();

    $this->actingAs($this->doctor)
        ->post(route('doctor.experience.update'), ['experiences' => [
            experienceRow(['id' => (string) $keep->id, 'hospital' => 'Kept And Renamed']),
        ]])
        ->assertSessionHasNoErrors();

    expect(DoctorExperience::find($remove->id))->toBeNull();
    Storage::disk('public')->assertMissing($remove->hospital_logo);

    $kept = $keep->fresh();
    expect($kept->id)->toBe($keep->id)
        ->and($kept->hospital)->toBe('Kept And Renamed')
        ->and($kept->hospital_logo)->toBe($keep->hospital_logo);
    Storage::disk('public')->assertExists($keep->hospital_logo);
});

test('a doctor can upload, replace and remove a hospital logo', function () {
    $this->actingAs($this->doctor)->post(route('doctor.experience.update'), ['experiences' => [
        experienceRow(['logo' => UploadedFile::fake()->image('logo1.png', 200, 200)]),
    ]])->assertSessionHasNoErrors();

    $experience = $this->doctor->experiences()->first();
    $first = $experience->hospital_logo;
    expect($first)->toStartWith('doctor-experience-logos/');
    Storage::disk('public')->assertExists($first);
    $this->get(route('doctor.experience'))->assertSee(asset('storage/'.$first), false);

    $this->post(route('doctor.experience.update'), ['experiences' => [
        experienceRow(['id' => (string) $experience->id, 'logo' => UploadedFile::fake()->image('logo2.jpg')]),
    ]])->assertSessionHasNoErrors();

    $second = $experience->fresh()->hospital_logo;
    expect($second)->not->toBe($first);
    Storage::disk('public')->assertMissing($first);
    Storage::disk('public')->assertExists($second);

    $this->post(route('doctor.experience.update'), ['experiences' => [
        experienceRow(['id' => (string) $experience->id, 'remove_logo' => '1']),
    ]])->assertSessionHasNoErrors();

    expect($experience->fresh()->hospital_logo)->toBeNull();
    Storage::disk('public')->assertMissing($second);
});

test('saving an empty list deletes all of the doctor\'s experience', function () {
    $this->doctor->experiences()->create(experienceRowForDb());

    $this->actingAs($this->doctor)
        ->post(route('doctor.experience.update'), [])
        ->assertSessionHasNoErrors();

    expect($this->doctor->experiences()->count())->toBe(0);
});

test('required fields and dates are validated, and nothing is saved', function (array $row, array $errors) {
    $existing = $this->doctor->experiences()->create(experienceRowForDb(['hospital' => 'Untouched']));

    $this->actingAs($this->doctor)
        ->from(route('doctor.experience'))
        ->post(route('doctor.experience.update'), ['experiences' => [
            experienceRow(['id' => (string) $existing->id, 'hospital' => 'Changed']),
            experienceRow($row),
        ]])
        ->assertRedirect(route('doctor.experience'))
        ->assertSessionHasErrors(array_map(fn ($field) => "experiences.1.$field", $errors));

    expect($this->doctor->experiences()->pluck('hospital')->all())->toBe(['Untouched']);
})->with([
    'missing required fields' => [
        ['hospital' => '', 'location' => '', 'job_description' => '', 'start_date' => ''],
        ['hospital', 'location', 'job_description', 'start_date'],
    ],
    'end date missing when not current' => [['end_date' => ''], ['end_date']],
    'end date before start date' => [['start_date' => '10/05/2022', 'end_date' => '09/05/2022'], ['end_date']],
    'dates in the future' => [['start_date' => '01/01/2027', 'end_date' => '02/01/2027'], ['start_date', 'end_date']],
    'wrong date format' => [['start_date' => '2020-03-01', 'end_date' => '31/02/2022'], ['start_date', 'end_date']],
    'unknown employment type' => [['employment_type' => '9'], ['employment_type']],
    'logo not an image' => [['logo' => UploadedFile::fake()->create('logo.pdf', 10, 'application/pdf')], ['logo']],
    'logo too large' => [['logo' => UploadedFile::fake()->image('logo.jpg')->size(4097)], ['logo']],
]);

test('a failed save shows the error and keeps what was typed', function () {
    $this->actingAs($this->doctor)
        ->from(route('doctor.experience'))
        ->followingRedirects()
        ->post(route('doctor.experience.update'), ['experiences' => [
            5 => experienceRow(['hospital' => 'Typed Hospital', 'end_date' => '']),
        ]])
        ->assertOk()
        ->assertSee('Please fix the highlighted fields below.')
        ->assertSee('value="Typed Hospital"', false)
        ->assertSee('name="experiences[5][hospital]"', false)
        ->assertSee('Enter an end date, or tick &quot;I Currently Working Here&quot;.', false);
});

test('a doctor cannot change or delete another doctor\'s experience', function () {
    $other = User::factory()->doctor()->create();
    $theirs = $other->experiences()->create(experienceRowForDb(['hospital' => 'Their Hospital']));

    $this->actingAs($this->doctor)
        ->post(route('doctor.experience.update'), ['experiences' => [
            experienceRow(['id' => (string) $theirs->id, 'hospital' => 'Hijacked']),
        ]])
        ->assertSessionHasErrors('experiences.0.id');

    $this->post(route('doctor.experience.update'), ['experiences' => [experienceRow()]])->assertSessionHasNoErrors();

    expect($theirs->fresh()->hospital)->toBe('Their Hospital')
        ->and($other->experiences()->count())->toBe(1)
        ->and($this->doctor->experiences()->count())->toBe(1);
});

test('patients and guests cannot save experience', function () {
    $patient = User::factory()->create();

    $this->actingAs($patient)
        ->post(route('doctor.experience.update'), ['experiences' => [experienceRow()]])
        ->assertRedirect(route('dashboard'));

    auth()->logout();
    $this->post(route('doctor.experience.update'), ['experiences' => [experienceRow()]])
        ->assertRedirect(route('login'));

    expect(DoctorExperience::count())->toBe(0);
});

/**
 * Attributes for creating a DoctorExperience directly.
 *
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function experienceRowForDb(array $overrides = []): array
{
    return array_merge([
        'title' => 'Consultant',
        'hospital' => 'City Heart Hospital',
        'location' => 'Kochi',
        'employment_type' => EmploymentType::PartTime,
        'job_description' => 'Cardiac care.',
        'start_date' => '2020-03-01',
        'end_date' => '2022-12-31',
        'is_current' => false,
    ], $overrides);
}
