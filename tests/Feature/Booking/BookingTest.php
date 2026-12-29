<?php

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Speciality;
use App\Models\User;
use Database\Seeders\SampleDoctorSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    // A Tuesday, 10:10 in India.
    $this->travelTo(now()->setDateTime(2026, 12, 29, 4, 40));
    Storage::fake('local');
});

function bookableDoctor(): array
{
    $doctor = User::factory()->doctor()->create(['first_name' => 'Asha', 'last_name' => 'Nair']);
    $clinic = $doctor->clinics()->create(['name' => 'Care Clinic', 'location' => 'Kochi', 'address' => '1 Main Road']);

    foreach (range(1, 7) as $day) {
        $doctor->businessHours()->create(['day_of_week' => $day, 'is_open' => true, 'start_time' => '09:00:00', 'end_time' => '12:00:00']);
    }

    $speciality = $doctor->doctorSpecialities()->create(['speciality_id' => Speciality::firstOrCreate(['name' => 'cardiologist'])->id]);
    $ecg = $speciality->services()->create(['name' => 'ECG', 'price' => 20]);
    $echo = $speciality->services()->create(['name' => 'Echo', 'price' => 35.5]);

    return compact('doctor', 'clinic', 'speciality', 'ecg', 'echo');
}

function stepData(array $d, array $override = []): array
{
    return array_replace([
        1 => ['speciality' => $d['speciality']->id, 'services' => [$d['ecg']->id, $d['echo']->id]],
        2 => ['appointment_type' => 1, 'clinic_id' => $d['clinic']->id],
        3 => ['date' => '2026-12-30', 'time' => '09:30'],
        4 => ['first_name' => 'Ravi', 'last_name' => 'K', 'phone' => '9876543210', 'email' => 'ravi@example.com', 'reason' => 'Chest pain'],
    ], $override);
}

function card(array $override = []): array
{
    return $override + ['card_holder' => 'Ravi K', 'card_number' => '4242 4242 4242 4242', 'expiry' => '12/30', 'cvv' => '123', 'amount' => 55.5];
}

function fillSteps($test, array $d, array $steps): void
{
    foreach ($steps as $step => $input) {
        $test->post(route('doctor.booking.store', [$d['doctor']->id, $step]), $input)->assertSessionHasNoErrors()
            ->assertRedirect(route('doctor.booking', [$d['doctor']->id, $step + 1]));
    }
}

function book($test, array $d, array $override = []): Booking
{
    fillSteps($test, $d, stepData($d, $override));
    $test->post(route('doctor.booking.store', [$d['doctor']->id, 5]), card())->assertSessionHasNoErrors();

    return Booking::latest('id')->firstOrFail();
}

test('guests are sent to login and doctors cannot book', function () {
    $d = bookableDoctor();
    $url = route('doctor.booking', $d['doctor']->id);

    $this->get($url)->assertRedirect(route('login'));
    $this->post(route('doctor.booking.store', [$d['doctor']->id, 1]))->assertRedirect(route('login'));
    $this->actingAs($d['doctor'])->get($url)->assertRedirect(route('doctor.dashboard'));
    $this->post(route('doctor.booking.store', [$d['doctor']->id, 1]))->assertRedirect(route('doctor.dashboard'));
});

test('a patient goes through every step, pays and sees the invoice', function () {
    $d = bookableDoctor();
    $patient = User::factory()->create();
    $this->actingAs($patient);
    $id = $d['doctor']->id;

    $this->get(route('doctor.booking', $id))->assertOk()->assertSeeText(['Dr. Asha Nair', 'ECG', '$35.50']);
    $steps = stepData($d);
    fillSteps($this, $d, [1 => $steps[1]]);
    $this->get(route('doctor.booking', [$id, 2]))->assertOk()->assertSeeText(['Video Call', 'Care Clinic']);
    fillSteps($this, $d, [2 => $steps[2]]);
    // 10:10 now in India: today starts at 10:30.
    $this->get(route('doctor.booking', [$id, 3]))->assertOk()->assertSee('value="10:30"', false)->assertDontSee('value="10:00"', false);
    fillSteps($this, $d, [3 => $steps[3]]);
    $this->get(route('doctor.booking', [$id, 4]))->assertOk()->assertSee($patient->email);
    fillSteps($this, $d, [4 => $steps[4] + ['attachment' => UploadedFile::fake()->create('report.pdf', 50, 'application/pdf')]]);
    $this->get(route('doctor.booking', [$id, 5]))->assertOk()->assertSeeText(['Total', '$55.50']);

    $response = $this->post(route('doctor.booking.store', [$id, 5]), card());
    $booking = Booking::firstOrFail();
    $response->assertRedirect(route('patient.bookings.confirmation', $booking));

    expect($booking->patient_id)->toBe($patient->id)->and($booking->doctor_id)->toBe($id)
        ->and($booking->status)->toBe(BookingStatus::Pending)->and((float) $booking->total_amount)->toBe(55.5)
        ->and($booking->end_time)->toBe('10:00:00')->and($booking->clinic_name)->toBe('Care Clinic')
        ->and($booking->payment->card_last4)->toBe('4242')->and($booking->payment->card_brand)->toBe('Visa');
    expect(json_encode(Payment::first()->getAttributes()))->not->toContain('4242424242424242');
    Storage::disk('local')->assertExists($booking->attachment);

    $this->get(route('patient.bookings.confirmation', $booking))->assertOk()->assertSeeText(['Booking Received', $booking->number]);
    $this->get(route('patient.bookings.show', $booking))->assertOk()->assertSeeText([$booking->invoiceNumber(), 'Ravi K', '$55.50', 'ending 4242']);
    $this->get(route('patient.bookings'))->assertOk()->assertSeeText($booking->number);
    $this->get(route('dashboard'))->assertOk()->assertSeeText(['Upcoming Appointments', 'Dr. Asha Nair', $booking->invoiceNumber()]);
    $this->get(route('bookings.attachment', $booking))->assertOk()->assertDownload($booking->number.'.pdf');

    // Sending the payment again does not make a second booking.
    $this->post(route('doctor.booking.store', [$id, 5]), card())->assertRedirect(route('doctor.booking', [$id, 1]));
    expect(Booking::count())->toBe(1);
});

test('steps cannot be skipped', function () {
    $d = bookableDoctor();
    $this->actingAs(User::factory()->create());
    $id = $d['doctor']->id;

    $this->get(route('doctor.booking', [$id, 5]))->assertRedirect(route('doctor.booking', [$id, 1]));
    $this->post(route('doctor.booking.store', [$id, 5]), card())->assertRedirect(route('doctor.booking', [$id, 1]));
    expect(Booking::count())->toBe(0);
});

test('every step validates against the database', function () {
    $d = bookableDoctor();
    $other = bookableDoctor();
    $this->actingAs(User::factory()->create());
    $post = fn (int $step, array $input) => $this->post(route('doctor.booking.store', [$d['doctor']->id, $step]), $input);
    $steps = stepData($d);

    $post(1, [])->assertSessionHasErrors(['speciality', 'services']);
    $post(1, ['speciality' => $other['speciality']->id, 'services' => [$other['ecg']->id]])->assertSessionHasErrors('speciality');
    $post(1, ['speciality' => $d['speciality']->id, 'services' => [$other['ecg']->id]])->assertSessionHasErrors('services.0');
    $post(1, $steps[1])->assertSessionHasNoErrors();

    $post(2, [])->assertSessionHasErrors('appointment_type');
    $post(2, ['appointment_type' => 9])->assertSessionHasErrors('appointment_type');
    $post(2, ['appointment_type' => 1])->assertSessionHasErrors('clinic_id');
    $post(2, ['appointment_type' => 1, 'clinic_id' => $other['clinic']->id])->assertSessionHasErrors('clinic_id');
    $post(2, ['appointment_type' => 2])->assertSessionHasNoErrors();

    $post(3, [])->assertSessionHasErrors(['date', 'time']);
    foreach ([['2026-12-28', '09:00'], ['2026-12-29', '09:00'], ['2026-12-30', '08:00'], ['2026-12-30', '12:00'], ['2026-12-30', '09:10'], ['2027-03-01', '09:00']] as [$date, $time]) {
        $post(3, compact('date', 'time'))->assertSessionHasErrors('time');
    }
    $post(3, $steps[3])->assertSessionHasNoErrors();

    $post(4, [])->assertSessionHasErrors(['first_name', 'phone', 'email', 'reason']);
    $post(4, ['phone' => 'abc', 'email' => 'nope'] + $steps[4])->assertSessionHasErrors(['phone', 'email']);
    $post(4, $steps[4] + ['attachment' => UploadedFile::fake()->create('a.exe', 5)])->assertSessionHasErrors('attachment');
    $post(4, $steps[4])->assertSessionHasNoErrors();

    $post(5, [])->assertSessionHasErrors(['card_holder', 'card_number', 'expiry', 'cvv']);
    $post(5, card(['card_number' => '4242 4242 4242 4241']))->assertSessionHasErrors('card_number');
    $post(5, card(['expiry' => '11/26']))->assertSessionHasErrors('expiry');
    $post(5, card(['cvv' => '1']))->assertSessionHasErrors('cvv');
    expect(session()->getOldInput())->not->toHaveKeys(['card_number', 'cvv', 'expiry']);
    expect(Booking::count())->toBe(0)->and(Payment::count())->toBe(0);
});

test('the amount is taken from the database, not from the form', function () {
    $d = bookableDoctor();
    $this->actingAs(User::factory()->create());
    fillSteps($this, $d, stepData($d));

    $this->post(route('doctor.booking.store', [$d['doctor']->id, 5]), card(['amount' => 1]))->assertSessionHas('error');
    $d['ecg']->update(['price' => 99]);
    $this->post(route('doctor.booking.store', [$d['doctor']->id, 5]), card())->assertSessionHas('error');
    expect(Booking::count())->toBe(0);
});

test('a booked time cannot be booked again, and a patient cannot be in two places', function () {
    $d = bookableDoctor();
    $other = bookableDoctor();
    $first = User::factory()->create();
    $second = User::factory()->create();

    // The second patient fills the steps, then the first one takes the time.
    $this->actingAs($second);
    fillSteps($this, $d, stepData($d));
    $kept = session()->all();
    $this->flushSession();
    $this->actingAs($first);
    book($this, $d);

    $this->flushSession();
    $this->actingAs($second)->withSession($kept)
        ->post(route('doctor.booking.store', [$d['doctor']->id, 5]), card())
        ->assertRedirect(route('doctor.booking', [$d['doctor']->id, 3]));
    expect(Booking::count())->toBe(1);

    $this->flushSession();
    $this->actingAs($first);
    fillSteps($this, $other, array_slice(stepData($other), 0, 2, true));
    $this->post(route('doctor.booking.store', [$other['doctor']->id, 3]), ['date' => '2026-12-30', 'time' => '09:30'])->assertSessionHasErrors('time');
});

test('other people cannot see a booking', function () {
    $d = bookableDoctor();
    $this->actingAs(User::factory()->create());
    $booking = book($this, $d);

    $this->actingAs(User::factory()->create());
    $this->get(route('patient.bookings.show', $booking))->assertNotFound();
    $this->get(route('patient.bookings.confirmation', $booking))->assertNotFound();
    $this->get(route('bookings.attachment', $booking))->assertNotFound();

    $this->actingAs(bookableDoctor()['doctor']);
    $this->get(route('doctor.appointments.show', $booking))->assertNotFound();
    $this->patch(route('doctor.appointments.update', $booking), ['status' => 2])->assertNotFound();
});

test('the doctor sees the booking and moves its status', function () {
    $d = bookableDoctor();
    $this->actingAs($patient = User::factory()->create());
    $booking = book($this, $d);

    // Patients cannot change the status.
    $this->patch(route('doctor.appointments.update', $booking), ['status' => 2])->assertRedirect(route('dashboard'));

    $this->actingAs($d['doctor']);
    $this->get(route('doctor.dashboard'))->assertOk()->assertSeeText(['Appointment Requests', 'Ravi K', 'Confirm']);
    $this->get(route('doctor.appointments', ['status' => 'pending']))->assertOk()->assertSeeText($booking->number);
    $this->get(route('doctor.appointments', ['status' => 'completed']))->assertOk()->assertDontSeeText($booking->number);
    $this->get(route('doctor.appointments.show', $booking))->assertOk()->assertSeeText(['Chest pain', '9876543210']);

    $this->patch(route('doctor.appointments.update', $booking), ['status' => 3])->assertSessionHas('error');
    $this->patch(route('doctor.appointments.update', $booking), ['status' => 2])->assertSessionHas('success');
    expect($booking->fresh()->status)->toBe(BookingStatus::Confirmed);
    $this->get(route('doctor.dashboard'))->assertSeeText('Upcoming Appointment')->assertDontSeeText('No confirmed appointments yet.');
    // Not before its start time.
    $this->patch(route('doctor.appointments.update', $booking), ['status' => 3])->assertSessionHas('error');
    $this->travelTo(now()->addDays(2));
    $this->patch(route('doctor.appointments.update', $booking), ['status' => 3])->assertSessionHas('success');
    $this->patch(route('doctor.appointments.update', $booking), ['status' => 4])->assertSessionHas('error');

    $this->actingAs($patient)->get(route('patient.bookings'))->assertSeeText('Completed');
});

test('cancelling marks the payment refunded and frees the time', function () {
    $d = bookableDoctor();
    $this->actingAs($patient = User::factory()->create());
    $booking = book($this, $d);

    $this->actingAs($d['doctor'])->patch(route('doctor.appointments.update', $booking), ['status' => 4]);
    expect($booking->fresh()->status)->toBe(BookingStatus::Cancelled)->and($booking->payment->fresh()->status)->toBe(Payment::REFUNDED);

    $this->actingAs($patient);
    expect(book($this, $d)->id)->not->toBe($booking->id);
});

test('an unavailable doctor cannot be booked', function () {
    $d = bookableDoctor();
    $d['doctor']->update(['is_available' => false]);

    $this->actingAs(User::factory()->create())->get(route('doctor.booking', $d['doctor']->id))
        ->assertRedirect(route('doctor.details', $d['doctor']->id));
});

test('empty dashboards and a doctor without a profile do not break', function () {
    $doctor = User::factory()->doctor()->create();
    $this->actingAs($doctor)->get(route('doctor.dashboard'))->assertOk()->assertSeeText('No invoices yet.');
    $this->get(route('doctor.appointments'))->assertOk();

    $this->actingAs(User::factory()->create());
    $this->get(route('dashboard'))->assertOk()->assertSeeText('No upcoming appointments.');
    $this->get(route('patient.bookings'))->assertOk();
    $this->get(route('doctor.booking', $doctor->id))->assertOk()->assertSeeText('has not added any services yet');
});

test('the sample seeder gives sample doctors bookable hours', function () {
    $this->seed(SampleDoctorSeeder::class);
    $this->seed(SampleDoctorSeeder::class);
    $doctor = User::where('email', 'anjali.menon@sample.example.com')->first();

    expect($doctor->businessHours()->count())->toBe(7);
});
