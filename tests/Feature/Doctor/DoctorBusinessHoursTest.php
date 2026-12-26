<?php

use App\Enums\WeekDay;
use App\Models\DoctorBusinessHour;
use App\Models\User;

/**
 * A full week as the form sends it: Monday to Friday 09:00 AM - 05:00 PM, weekend closed.
 * $overrides is keyed by day number (1 = Monday ... 7 = Sunday).
 *
 * @param  array<int, array<string, mixed>>  $overrides
 * @return array<int, array<string, mixed>>
 */
function weekHours(array $overrides = []): array
{
    $hours = [];
    foreach (WeekDay::cases() as $day) {
        $open = $day->value <= 5;
        $hours[$day->value] = array_merge(
            $open ? ['is_open' => '1', 'start_time' => '09:00 AM', 'end_time' => '05:00 PM'] : ['is_open' => '0'],
            $overrides[$day->value] ?? [],
        );
    }

    return $hours;
}

beforeEach(function () {
    $this->doctor = User::factory()->doctor()->create();
});

test('before the first save, Monday to Friday 9 to 5 is suggested', function () {
    $this->actingAs($this->doctor)
        ->get(route('doctor.hours'))
        ->assertOk()
        ->assertSee('action="'.route('doctor.hours.update').'"', false)
        ->assertSee('You have not saved your business hours yet.')
        ->assertSee('name="hours[1][start_time]" value="09:00 AM"', false)
        ->assertSee('name="hours[5][end_time]" value="05:00 PM"', false)
        ->assertSee('name="hours[1][is_open]" value="1"', false)
        ->assertSee('name="hours[6][is_open]" value="0"', false)
        ->assertSee('name="hours[7][is_open]" value="0"', false);
});

test('a doctor can save their business hours', function () {
    $this->actingAs($this->doctor)
        ->post(route('doctor.hours.update'), ['hours' => weekHours([
            3 => ['start_time' => '10:30 AM', 'end_time' => '01:15 PM'],
            6 => ['is_open' => '1', 'start_time' => '9:00 am', 'end_time' => '12:00 pm'], // tidied to 09:00 AM / 12:00 PM
        ])])
        ->assertRedirect(route('doctor.hours'))
        ->assertSessionHasNoErrors()
        ->assertSessionHas('success', 'Business hours updated successfully.');

    $hours = $this->doctor->fresh()->businessHours;
    expect($hours)->toHaveCount(7)
        ->and($hours->pluck('day_of_week')->all())->toBe(WeekDay::cases())
        ->and($hours->every(fn ($h) => $h->user_id === $this->doctor->id))->toBeTrue();

    $byDay = $hours->keyBy(fn ($h) => $h->day_of_week->value);
    expect($byDay[1]->only(['is_open', 'start_time', 'end_time']))->toBe(['is_open' => true, 'start_time' => '09:00:00', 'end_time' => '17:00:00'])
        ->and($byDay[3]->only(['start_time', 'end_time']))->toBe(['start_time' => '10:30:00', 'end_time' => '13:15:00'])
        ->and($byDay[6]->only(['is_open', 'start_time', 'end_time']))->toBe(['is_open' => true, 'start_time' => '09:00:00', 'end_time' => '12:00:00'])
        ->and($byDay[7]->only(['is_open', 'start_time', 'end_time']))->toBe(['is_open' => false, 'start_time' => null, 'end_time' => null])
        ->and($byDay[1]->hoursLabel())->toBe('09:00 AM - 05:00 PM')
        ->and($byDay[7]->hoursLabel())->toBe('Closed');
});

test('the page shows the saved hours', function () {
    $this->actingAs($this->doctor)->post(route('doctor.hours.update'), ['hours' => weekHours([
        1 => ['is_open' => '0'],
        2 => ['start_time' => '08:15 AM', 'end_time' => '04:45 PM'],
    ])]);

    $this->get(route('doctor.hours'))
        ->assertOk()
        ->assertDontSee('You have not saved your business hours yet.')
        ->assertSee('name="hours[1][is_open]" value="0"', false)
        ->assertSee('name="hours[2][start_time]" value="08:15 AM"', false)
        ->assertSee('name="hours[2][end_time]" value="04:45 PM"', false)
        ->assertSee('08:15 AM - 04:45 PM')
        ->assertSeeInOrder(['Monday', 'Closed', 'Tuesday', '08:15 AM - 04:45 PM']);
});

test('saving again updates the same seven rows', function () {
    $this->actingAs($this->doctor)->post(route('doctor.hours.update'), ['hours' => weekHours()]);
    $ids = $this->doctor->businessHours()->pluck('id')->all();

    $this->post(route('doctor.hours.update'), ['hours' => weekHours([1 => ['is_open' => '0'], 7 => ['is_open' => '1', 'start_time' => '10:00 AM', 'end_time' => '02:00 PM']])])
        ->assertSessionHasNoErrors();

    $hours = $this->doctor->businessHours()->get();
    expect($hours->pluck('id')->all())->toBe($ids)
        ->and(DoctorBusinessHour::count())->toBe(7)
        ->and($hours[0]->is_open)->toBeFalse()
        ->and($hours[0]->start_time)->toBeNull()
        ->and($hours[6]->hoursLabel())->toBe('10:00 AM - 02:00 PM');
});

test('a closed day ignores any times sent with it, and missing days are saved as closed', function () {
    $this->actingAs($this->doctor)
        ->post(route('doctor.hours.update'), ['hours' => [
            1 => ['is_open' => '1', 'start_time' => '09:00 AM', 'end_time' => '05:00 PM'],
            2 => ['is_open' => '0', 'start_time' => 'garbage', 'end_time' => ''],
        ]])
        ->assertSessionHasNoErrors();

    $hours = $this->doctor->businessHours()->get()->keyBy(fn ($h) => $h->day_of_week->value);
    expect($hours)->toHaveCount(7)
        ->and($hours[1]->is_open)->toBeTrue()
        ->and($hours[2]->only(['is_open', 'start_time']))->toBe(['is_open' => false, 'start_time' => null])
        ->and($hours->except([1])->every(fn ($h) => ! $h->is_open))->toBeTrue();
});

test('the times of open days are validated, and nothing is saved', function (array $day, array $errors) {
    $this->actingAs($this->doctor)->post(route('doctor.hours.update'), ['hours' => weekHours()]);

    $this->from(route('doctor.hours'))
        ->post(route('doctor.hours.update'), ['hours' => weekHours([1 => ['start_time' => '07:00 AM'], 4 => $day])])
        ->assertRedirect(route('doctor.hours'))
        ->assertSessionHasErrors(array_map(fn ($field) => "hours.4.$field", $errors));

    // Monday's change was not saved either.
    expect($this->doctor->businessHours()->first()->start_time)->toBe('09:00:00');
})->with([
    'missing times' => [['start_time' => '', 'end_time' => ''], ['start_time', 'end_time']],
    'to before from' => [['start_time' => '05:00 PM', 'end_time' => '09:00 AM'], ['end_time']],
    'to same as from' => [['start_time' => '09:00 AM', 'end_time' => '09:00 AM'], ['end_time']],
    'not a time' => [['start_time' => 'nine', 'end_time' => '25:00 PM'], ['start_time', 'end_time']],
    '24-hour time' => [['start_time' => '13:00', 'end_time' => '17:00'], ['start_time', 'end_time']],
]);

test('only the seven days of the week are accepted', function () {
    $this->actingAs($this->doctor)
        ->post(route('doctor.hours.update'), ['hours' => weekHours() + [8 => ['is_open' => '1']]])
        ->assertSessionHasNoErrors(); // unknown days are dropped

    expect($this->doctor->businessHours()->count())->toBe(7);
});

test('a failed save shows the error and keeps what was typed', function () {
    $this->actingAs($this->doctor)
        ->from(route('doctor.hours'))
        ->followingRedirects()
        ->post(route('doctor.hours.update'), ['hours' => weekHours([
            2 => ['start_time' => '06:00 PM', 'end_time' => '08:00 AM'],
            6 => ['is_open' => '1', 'start_time' => '11:00 AM', 'end_time' => '03:00 PM'],
        ])])
        ->assertOk()
        ->assertSee('Please fix the highlighted times below.')
        ->assertSee('The &quot;To&quot; time must be later than the &quot;From&quot; time.', false)
        ->assertSee('name="hours[2][start_time]" value="06:00 PM"', false)
        ->assertSee('name="hours[6][is_open]" value="1"', false)
        ->assertSee('name="hours[6][start_time]" value="11:00 AM"', false);

    expect(DoctorBusinessHour::count())->toBe(0);
});

test('each doctor only changes their own hours', function () {
    $other = User::factory()->doctor()->create();
    $this->actingAs($other)->post(route('doctor.hours.update'), ['hours' => weekHours()]);

    $this->actingAs($this->doctor)->post(route('doctor.hours.update'), ['hours' => weekHours([1 => ['is_open' => '0']])]);

    expect($other->businessHours()->first()->is_open)->toBeTrue()
        ->and($this->doctor->businessHours()->first()->is_open)->toBeFalse()
        ->and(DoctorBusinessHour::count())->toBe(14);
});

test('patients and guests cannot save business hours', function () {
    $patient = User::factory()->create();

    $this->actingAs($patient)
        ->post(route('doctor.hours.update'), ['hours' => weekHours()])
        ->assertRedirect(route('dashboard'));

    auth()->logout();
    $this->post(route('doctor.hours.update'), ['hours' => weekHours()])
        ->assertRedirect(route('login'));

    expect(DoctorBusinessHour::count())->toBe(0);
});
