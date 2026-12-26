<?php

use App\Models\DoctorService;
use App\Models\DoctorSpeciality;
use App\Models\Speciality;
use App\Models\User;

/**
 * One valid service row as the form sends it, with optional overrides.
 *
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function serviceRow(array $overrides = []): array
{
    return array_merge([
        'name' => 'General Checkup',
        'price' => '450',
        'about' => 'Full body checkup',
    ], $overrides);
}

/**
 * Gives a doctor a speciality with services, as if saved from the page.
 *
 * @param  array<int, array<string, mixed>>  $services
 */
function addDoctorSpeciality(User $doctor, Speciality $speciality, array $services = [['name' => 'Consultation', 'price' => 300]]): DoctorSpeciality
{
    $doctorSpeciality = $doctor->doctorSpecialities()->create(['speciality_id' => $speciality->id]);
    $doctorSpeciality->services()->createMany($services);

    return $doctorSpeciality;
}

beforeEach(function () {
    $this->doctor = User::factory()->doctor()->create();
    $this->cardiology = Speciality::create(['name' => 'Cardiology']);
    $this->neurology = Speciality::create(['name' => 'Neurology']);
    $this->urology = Speciality::create(['name' => 'Urology']);
});

test('the page lists the specialities from the database and starts with one blank speciality', function () {
    $this->actingAs($this->doctor)
        ->get(route('specialities.services'))
        ->assertOk()
        ->assertSee('action="'.route('specialities.services.update').'"', false)
        ->assertSeeInOrder(['Select Speciality', 'Cardiology', 'Neurology', 'Urology'])
        ->assertSee('New Speciality')
        ->assertSee('name="specialities[0][speciality_id]"', false)
        ->assertSee('name="specialities[0][services][0][name]"', false)
        ->assertDontSee('name="specialities[0][services][0][id]"', false);
});

test('the page explains when there are no specialities in the system', function () {
    Speciality::query()->delete();

    $this->actingAs($this->doctor)
        ->get(route('specialities.services'))
        ->assertOk()
        ->assertSee('No specialities have been added to the system yet')
        ->assertDontSee('id="doctorServicesForm"', false);
});

test('a doctor can add several specialities with several services at once', function () {
    $this->actingAs($this->doctor)
        ->post(route('specialities.services.update'), ['specialities' => [
            ['speciality_id' => $this->cardiology->id, 'services' => [
                serviceRow(),
                serviceRow(['name' => 'ECG', 'price' => '199.50', 'about' => '']),
            ]],
            ['speciality_id' => $this->neurology->id, 'services' => [
                serviceRow(['name' => 'Consultation', 'price' => '600']),
            ]],
        ]])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('specialities.services'))
        ->assertSessionHas('success');

    $specialities = $this->doctor->doctorSpecialities()->with('services')->get();
    expect($specialities)->toHaveCount(2)
        ->and($specialities[0]->speciality_id)->toBe($this->cardiology->id)
        ->and($specialities[0]->services->pluck('name')->all())->toBe(['General Checkup', 'ECG'])
        ->and($specialities[0]->services[1]->price)->toBe('199.50')
        ->and($specialities[0]->services[1]->about)->toBeNull()
        ->and($specialities[1]->speciality_id)->toBe($this->neurology->id)
        ->and($specialities[1]->services[0]->price)->toBe('600.00')
        ->and($this->doctor->services()->count())->toBe(3);
});

test('the page shows the saved specialities and services', function () {
    $saved = addDoctorSpeciality($this->doctor, $this->neurology, [
        ['name' => 'Nerve Study', 'price' => 1250.5, 'about' => 'Takes an hour'],
    ]);
    $service = $saved->services()->first();

    $response = $this->actingAs($this->doctor)
        ->get(route('specialities.services'))
        ->assertOk()
        ->assertSee('<option value="'.$this->neurology->id.'" selected>Neurology</option>', false)
        ->assertSee('name="specialities[0][services][0][id]" value="'.$service->id.'"', false)
        ->assertSee('value="Nerve Study"', false)
        ->assertSee('value="1250.50"', false)
        ->assertSee('value="Takes an hour"', false)
        ->assertSee('<div class="js-speciality-label">Neurology</div>', false);

    // "New Speciality" appears only in the hidden "Add New" template, not as a blank entry.
    expect(substr_count($response->getContent(), 'js-speciality-label">New Speciality'))->toBe(1);
});

test('saving edits services in place, keeps their ids and removes deleted ones', function () {
    $cardio = addDoctorSpeciality($this->doctor, $this->cardiology, [
        ['name' => 'Consultation', 'price' => 300],
        ['name' => 'ECG', 'price' => 200],
    ]);
    addDoctorSpeciality($this->doctor, $this->urology);
    [$consultation, $ecg] = $cardio->services()->get()->all();

    $this->actingAs($this->doctor)
        ->post(route('specialities.services.update'), ['specialities' => [
            ['speciality_id' => $this->cardiology->id, 'services' => [
                serviceRow(['id' => $consultation->id, 'name' => 'Consultation (30 min)', 'price' => '350']),
                serviceRow(['name' => 'Echo', 'price' => '900']),
            ]],
        ]])
        ->assertSessionHasNoErrors();

    $consultation->refresh();
    expect($consultation->name)->toBe('Consultation (30 min)')
        ->and($consultation->price)->toBe('350.00')
        ->and(DoctorService::find($ecg->id))->toBeNull()
        ->and($cardio->services()->pluck('name')->all())->toBe(['Consultation (30 min)', 'Echo'])
        // Urology was left out, so it is removed with its services.
        ->and($this->doctor->doctorSpecialities()->pluck('speciality_id')->all())->toBe([$this->cardiology->id])
        ->and(DoctorService::count())->toBe(2);
});

test('changing the speciality of a saved group keeps its services', function () {
    $cardio = addDoctorSpeciality($this->doctor, $this->cardiology);
    $service = $cardio->services()->first();

    $this->actingAs($this->doctor)
        ->post(route('specialities.services.update'), ['specialities' => [
            ['speciality_id' => $this->neurology->id, 'services' => [
                serviceRow(['id' => $service->id, 'name' => 'Consultation', 'price' => '300']),
            ]],
        ]])
        ->assertSessionHasNoErrors();

    $service->refresh();
    expect($service->doctorSpeciality->speciality_id)->toBe($this->neurology->id)
        ->and(DoctorSpeciality::find($cardio->id))->toBeNull()
        ->and($this->doctor->services()->count())->toBe(1);
});

test('two saved specialities can swap without errors', function () {
    $cardioService = addDoctorSpeciality($this->doctor, $this->cardiology, [['name' => 'Heart', 'price' => 1]])->services()->first();
    $neuroService = addDoctorSpeciality($this->doctor, $this->neurology, [['name' => 'Brain', 'price' => 2]])->services()->first();

    $this->actingAs($this->doctor)
        ->post(route('specialities.services.update'), ['specialities' => [
            ['speciality_id' => $this->neurology->id, 'services' => [serviceRow(['id' => $cardioService->id, 'name' => 'Heart', 'price' => '1'])]],
            ['speciality_id' => $this->cardiology->id, 'services' => [serviceRow(['id' => $neuroService->id, 'name' => 'Brain', 'price' => '2'])]],
        ]])
        ->assertSessionHasNoErrors();

    expect($cardioService->refresh()->doctorSpeciality->speciality_id)->toBe($this->neurology->id)
        ->and($neuroService->refresh()->doctorSpeciality->speciality_id)->toBe($this->cardiology->id)
        ->and(DoctorSpeciality::count())->toBe(2);
});

test('blank rows are ignored and an empty page removes everything', function () {
    addDoctorSpeciality($this->doctor, $this->cardiology);

    $this->actingAs($this->doctor)
        ->post(route('specialities.services.update'), ['specialities' => [
            ['speciality_id' => '', 'services' => [['name' => '', 'price' => '', 'about' => '']]],
        ]])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('specialities.services'));

    expect(DoctorSpeciality::count())->toBe(0)
        ->and(DoctorService::count())->toBe(0);

    // Blank extra service rows next to a filled one are skipped too.
    $this->actingAs($this->doctor)
        ->post(route('specialities.services.update'), ['specialities' => [
            ['speciality_id' => $this->urology->id, 'services' => [
                serviceRow(),
                ['name' => '', 'price' => '', 'about' => ''],
            ]],
        ]])
        ->assertSessionHasNoErrors();

    expect($this->doctor->services()->count())->toBe(1);
});

test('the same service name can be used under different specialities', function () {
    $this->actingAs($this->doctor)
        ->post(route('specialities.services.update'), ['specialities' => [
            ['speciality_id' => $this->cardiology->id, 'services' => [serviceRow(['name' => 'Consultation'])]],
            ['speciality_id' => $this->neurology->id, 'services' => [serviceRow(['name' => 'Consultation'])]],
        ]])
        ->assertSessionHasNoErrors();

    expect($this->doctor->services()->count())->toBe(2);
});

test('invalid input is rejected and nothing is saved', function (Closure $makeInput, string $errorKey) {
    addDoctorSpeciality($this->doctor, $this->urology);

    $this->actingAs($this->doctor)
        ->from(route('specialities.services'))
        ->post(route('specialities.services.update'), ['specialities' => $makeInput($this)])
        ->assertRedirect(route('specialities.services'))
        ->assertSessionHasErrors($errorKey);

    expect(DoctorSpeciality::count())->toBe(1)
        ->and(DoctorSpeciality::first()->speciality_id)->toBe($this->urology->id)
        ->and(DoctorService::pluck('name')->all())->toBe(['Consultation']);
})->with([
    'no speciality chosen' => [fn ($t) => [['speciality_id' => '', 'services' => [serviceRow()]]], 'specialities.0.speciality_id'],
    'unknown speciality' => [fn ($t) => [['speciality_id' => 999999, 'services' => [serviceRow()]]], 'specialities.0.speciality_id'],
    'same speciality twice' => [fn ($t) => [
        ['speciality_id' => $t->cardiology->id, 'services' => [serviceRow()]],
        ['speciality_id' => $t->cardiology->id, 'services' => [serviceRow(['name' => 'ECG'])]],
    ], 'specialities.1.speciality_id'],
    'speciality without services' => [fn ($t) => [['speciality_id' => $t->cardiology->id, 'services' => [['name' => '', 'price' => '', 'about' => '']]]], 'specialities.0.services'],
    'missing service name' => [fn ($t) => [['speciality_id' => $t->cardiology->id, 'services' => [serviceRow(['name' => ''])]]], 'specialities.0.services.0.name'],
    'service name too long' => [fn ($t) => [['speciality_id' => $t->cardiology->id, 'services' => [serviceRow(['name' => str_repeat('a', 151)])]]], 'specialities.0.services.0.name'],
    'missing price' => [fn ($t) => [['speciality_id' => $t->cardiology->id, 'services' => [serviceRow(['price' => ''])]]], 'specialities.0.services.0.price'],
    'price is not a number' => [fn ($t) => [['speciality_id' => $t->cardiology->id, 'services' => [serviceRow(['price' => 'free'])]]], 'specialities.0.services.0.price'],
    'negative price' => [fn ($t) => [['speciality_id' => $t->cardiology->id, 'services' => [serviceRow(['price' => '-5'])]]], 'specialities.0.services.0.price'],
    'price with 3 decimals' => [fn ($t) => [['speciality_id' => $t->cardiology->id, 'services' => [serviceRow(['price' => '10.555'])]]], 'specialities.0.services.0.price'],
    'about too long' => [fn ($t) => [['speciality_id' => $t->cardiology->id, 'services' => [serviceRow(['about' => str_repeat('a', 256)])]]], 'specialities.0.services.0.about'],
    'same service twice under one speciality' => [fn ($t) => [['speciality_id' => $t->cardiology->id, 'services' => [
        serviceRow(['name' => 'ECG']),
        serviceRow(['name' => ' ecg ']),
    ]]], 'specialities.0.services.1.name'],
    'too many services' => [fn ($t) => [['speciality_id' => $t->cardiology->id, 'services' => array_map(
        fn (int $i) => serviceRow(['name' => "Service $i"]),
        range(1, DoctorSpeciality::MAX_SERVICES + 1)
    )]], 'specialities.0.services'],
]);

test('a free service (price 0) is allowed', function () {
    $this->actingAs($this->doctor)
        ->post(route('specialities.services.update'), ['specialities' => [
            ['speciality_id' => $this->cardiology->id, 'services' => [serviceRow(['price' => '0'])]],
        ]])
        ->assertSessionHasNoErrors();

    expect($this->doctor->services()->first()->price)->toBe('0.00');
});

test('a failed save keeps what the doctor typed', function () {
    $this->actingAs($this->doctor)
        ->from(route('specialities.services'))
        ->followingRedirects()
        ->post(route('specialities.services.update'), ['specialities' => [
            3 => ['speciality_id' => $this->neurology->id, 'services' => [
                5 => serviceRow(['name' => 'Nerve Study', 'price' => '']),
            ]],
        ]])
        ->assertOk()
        ->assertSee('Please fix the highlighted fields below.')
        ->assertSee('Enter the price.')
        ->assertSee('<option value="'.$this->neurology->id.'" selected>Neurology</option>', false)
        ->assertSee('name="specialities[3][services][5][name]" value="Nerve Study"', false);
});

test('a doctor cannot change or remove another doctor\'s services', function () {
    $otherDoctor = User::factory()->doctor()->create();
    $otherService = addDoctorSpeciality($otherDoctor, $this->cardiology)->services()->first();

    $this->actingAs($this->doctor)
        ->post(route('specialities.services.update'), ['specialities' => [
            ['speciality_id' => $this->cardiology->id, 'services' => [
                serviceRow(['id' => $otherService->id, 'name' => 'Hacked']),
            ]],
        ]])
        ->assertSessionHasErrors('specialities.0.services.0.id');

    // Saving an empty page only clears this doctor's own list.
    $this->actingAs($this->doctor)
        ->post(route('specialities.services.update'), ['specialities' => []])
        ->assertSessionHasNoErrors();

    expect($otherService->refresh()->name)->toBe('Consultation')
        ->and($otherDoctor->services()->count())->toBe(1)
        ->and($this->doctor->doctorSpecialities()->count())->toBe(0);
});

test('removing a speciality from the system removes it from doctors', function () {
    addDoctorSpeciality($this->doctor, $this->cardiology);
    addDoctorSpeciality($this->doctor, $this->neurology);

    $this->cardiology->delete();

    expect($this->doctor->doctorSpecialities()->pluck('speciality_id')->all())->toBe([$this->neurology->id])
        ->and($this->doctor->services()->count())->toBe(1);
});

test('patients and guests cannot open or save the page', function () {
    $patient = User::factory()->create();

    $this->actingAs($patient)
        ->get(route('specialities.services'))
        ->assertRedirect(route('dashboard'));

    $this->actingAs($patient)
        ->post(route('specialities.services.update'), ['specialities' => [
            ['speciality_id' => $this->cardiology->id, 'services' => [serviceRow()]],
        ]])
        ->assertRedirect(route('dashboard'));

    auth()->logout();

    $this->get(route('specialities.services'))->assertRedirect(route('login'));
    $this->post(route('specialities.services.update'), [])->assertRedirect(route('login'));

    expect(DoctorSpeciality::count())->toBe(0);
});
