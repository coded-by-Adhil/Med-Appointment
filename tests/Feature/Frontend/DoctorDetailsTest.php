<?php

use App\Models\Speciality;
use App\Models\User;
use Database\Seeders\SampleDoctorSeeder;
use Illuminate\Support\Facades\DB;

function fullDoctor(): User
{
    $doctor = User::factory()->doctor()->create([
        'first_name' => 'Real', 'last_name' => 'Person', 'display_name' => null,
        'designation' => 'MBBS, MS', 'email' => 'real@clinic.test', 'phone' => '9000000001',
    ]);
    $doctor->languages()->create(['language' => 'Tamil']);
    $doctor->memberships()->create(['title' => 'Surgeons Guild', 'about' => 'Fellow']);
    $doctor->experiences()->create([
        'title' => 'Surgeon', 'hospital' => 'Lakeside Hospital', 'location' => 'Aluva', 'employment_type' => 2,
        'job_description' => 'Knee surgery', 'start_date' => now()->subYears(6)->toDateString(), 'is_current' => true,
    ]);
    $doctor->educations()->create([
        'institution' => 'North College', 'course' => 'MS Ortho', 'start_date' => '2010-01-01',
        'end_date' => '2013-01-01', 'description' => 'Orthopaedics',
    ]);
    $clinic = $doctor->clinics()->create(['name' => 'Bone Clinic', 'location' => 'Aluva', 'address' => '12 River Road']);
    $clinic->images()->create(['image' => 'doctor-clinic-gallery/one.jpg']);
    $doctor->businessHours()->create(['day_of_week' => 1, 'is_open' => true, 'start_time' => '10:00:00', 'end_time' => '14:00:00']);
    $listed = $doctor->doctorSpecialities()->create(['speciality_id' => Speciality::create(['name' => 'orthopaedist'])->id]);
    $listed->services()->create(['name' => 'Knee Review', 'price' => 30]);
    $listed->services()->create(['name' => 'Cast Removal', 'price' => 12.5]);

    return $doctor;
}

test('it shows the saved details of the chosen doctor only', function () {
    $doctor = fullDoctor();
    User::factory()->doctor()->create(['first_name' => 'Someoneelse']);

    $this->get(route('doctor.details', $doctor->id))->assertOk()
        ->assertSeeText([
            'Dr. Real Person', 'MBBS, MS', 'Speaks : Tamil', 'Orthopaedist', 'Lakeside Hospital', 'Part Time',
            'In Practice for 6 Years', 'North College', 'MS Ortho', 'Knee Review', '$12.50 - $30', 'Bone Clinic',
            '12 River Road', 'Surgeons Guild', '10:00 AM - 02:00 PM', 'Accepting New Patients',
        ])
        ->assertSee('doctor-clinic-gallery/one.jpg')
        ->assertDontSee('Someoneelse')
        ->assertDontSee('real@clinic.test')
        ->assertDontSee('9000000001');
});

test('a real doctor never gets demo content', function () {
    $doctor = User::factory()->doctor()->create(['first_name' => 'Bare', 'last_name' => null]);

    $this->get(route('doctor.details', $doctor->id))->assertOk()
        ->assertSeeText('This doctor has not added more details yet.')
        ->assertDontSee(['Demo', 'Recommended', 'Reviews', 'Appointment Booked', 'Video Call', 'id="experience"'], false);
});

test('a sample doctor shows saved data plus demo content, without saving it', function () {
    $this->seed(SampleDoctorSeeder::class);
    $doctor = User::where('email', 'anjali.menon@sample.example.com')->first();

    $this->get(route('doctor.details', $doctor->id))->assertOk()
        ->assertSeeText(['Heart Care Clinic', 'Heart Checkup', 'City General Hospital (Demo)', 'Reviews (Demo)', 'Recommended'])
        ->assertDontSee('@sample.example.com');

    expect($doctor->experiences()->count())->toBe(0)->and($doctor->businessHours()->count())->toBe(0);
});

test('saved data replaces the demo content of a sample doctor', function () {
    $this->seed(SampleDoctorSeeder::class);
    $doctor = User::where('email', 'rahul.varma@sample.example.com')->first();
    $doctor->experiences()->create([
        'hospital' => 'Saved Hospital', 'location' => 'Kochi', 'employment_type' => 1,
        'job_description' => 'Dialysis', 'start_date' => '2020-01-01', 'is_current' => true,
    ]);

    $this->get(route('doctor.details', $doctor->id))->assertOk()
        ->assertSeeText('Saved Hospital')
        ->assertDontSeeText('City General Hospital (Demo)');
});

test('patients, unknown ids and non numbers give a 404', function () {
    $patient = User::factory()->create();

    $this->get('/doctor/details/'.$patient->id)->assertNotFound();
    $this->get('/doctor/details/999999')->assertNotFound();
    $this->get('/doctor/details/abc')->assertNotFound();
});

test('text typed by a doctor is escaped', function () {
    $doctor = User::factory()->doctor()->create(['designation' => '<script>alert(1)</script>']);

    $this->get(route('doctor.details', $doctor->id))->assertOk()->assertDontSee('<script>alert(1)</script>', false);
});

test('the query count does not grow with more entries', function () {
    $doctor = fullDoctor();
    $count = function () use ($doctor): int {
        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->get(route('doctor.details', $doctor->id))->assertOk();

        return count(DB::getQueryLog());
    };

    $before = $count();
    $doctor->clinics()->create(['name' => 'Second', 'location' => 'Kochi', 'address' => 'Kochi']);
    $doctor->memberships()->create(['title' => 'Another']);

    expect($count())->toBeLessThanOrEqual($before);
});

test('the home page links to the details page', function () {
    $doctor = User::factory()->doctor()->create();

    $this->get('/')->assertOk()->assertSee(route('doctor.details', $doctor->id));
});
