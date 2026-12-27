<?php

use App\Models\User;
use Database\Seeders\SampleDoctorSeeder;
use Illuminate\Support\Facades\DB;

test('the home page works without any doctors', function () {
    $this->get('/')->assertOk()->assertSee('No doctors available at the moment.');
});

test('it shows doctors with their speciality, location and lowest fee, never patients', function () {
    $this->seed(SampleDoctorSeeder::class);
    User::where('email', 'anjali.menon@sample.example.com')->first()
        ->doctorSpecialities()->first()->services()->create(['name' => 'Follow up', 'price' => 15]);
    User::factory()->create(['first_name' => 'Patientperson']);

    $this->get('/')->assertOk()
        ->assertSee('Dr. Anjali Menon')
        ->assertSee('Cardiologist')
        ->assertSee('Kochi, Kerala')
        ->assertSee('$15')
        ->assertSee('Unavailable')
        ->assertDontSee('Patientperson')
        ->assertDontSee('@sample.example.com');
});

test('a doctor with an empty profile does not break the page', function () {
    User::factory()->doctor()->create(['first_name' => 'Bare', 'last_name' => null]);

    $this->get('/')->assertOk()->assertSee('Dr. Bare')->assertSee('N/A')->assertSee('Location not added');
});

test('at most 12 doctors are shown and the query count does not grow with them', function () {
    $count = function (): int {
        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->get('/')->assertOk();

        return count(DB::getQueryLog());
    };

    $this->seed(SampleDoctorSeeder::class);
    $withSeven = $count();
    User::factory()->doctor()->count(10)->create();

    expect($count())->toBeLessThanOrEqual($withSeven);
    expect($this->get('/')->viewData('doctors'))->toHaveCount(12);
});

test('running the sample seeder twice adds no duplicates', function () {
    $this->seed(SampleDoctorSeeder::class);
    $this->seed(SampleDoctorSeeder::class);

    expect(User::where('email', 'like', '%@sample.example.com')->count())->toBe(7);
});
