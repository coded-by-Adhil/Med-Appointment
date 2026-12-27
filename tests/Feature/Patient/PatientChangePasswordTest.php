<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * The form as the patient fills it in, with optional overrides.
 *
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function patientPasswordForm(array $overrides = []): array
{
    return array_merge([
        'current_password' => 'old-secret-123',
        'password' => 'New-Secret-456',
        'password_confirmation' => 'New-Secret-456',
    ], $overrides);
}

beforeEach(function () {
    $this->patient = User::factory()->create(['password' => Hash::make('old-secret-123')]);
});

test('the page shows the change password form', function () {
    $this->actingAs($this->patient)
        ->get(route('patient.change.password'))
        ->assertOk()
        ->assertSee('action="'.route('patient.change.password.update').'"', false)
        ->assertSee('name="current_password"', false)
        ->assertSee('name="password"', false)
        ->assertSee('name="password_confirmation"', false);
});

test('a patient can change their password and is sent to the login page', function () {
    $this->actingAs($this->patient)
        ->post(route('patient.change.password.update'), patientPasswordForm())
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('login'))
        ->assertSessionHas('status', 'Your password has been changed. Please log in with your new password.');

    $this->assertGuest();
    expect(Hash::check('New-Secret-456', $this->patient->refresh()->password))->toBeTrue();

    // The login page shows the message.
    $this->get(route('login'))->assertSee('Your password has been changed.');

    // The new password works and the old one does not.
    $this->post(route('login'), ['email' => $this->patient->email, 'password' => 'old-secret-123']);
    $this->assertGuest();

    $this->post(route('login'), ['email' => $this->patient->email, 'password' => 'New-Secret-456'])
        ->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs($this->patient);
});

test('changing the password signs the patient out on other devices', function () {
    config(['session.driver' => 'database']);
    $otherPatient = User::factory()->create();
    foreach ([[$this->patient->id, 'phone'], [$this->patient->id, 'laptop'], [$otherPatient->id, 'theirs']] as [$userId, $id]) {
        DB::table('sessions')->insert(['id' => $id, 'user_id' => $userId, 'payload' => '', 'last_activity' => time()]);
    }

    $this->actingAs($this->patient)
        ->post(route('patient.change.password.update'), patientPasswordForm())
        ->assertRedirect(route('login'));

    expect(DB::table('sessions')->where('user_id', $this->patient->id)->count())->toBe(0)
        ->and(DB::table('sessions')->where('user_id', $otherPatient->id)->count())->toBe(1);
});

test('a wrong old password is rejected', function () {
    $this->actingAs($this->patient)
        ->from(route('patient.change.password'))
        ->post(route('patient.change.password.update'), patientPasswordForm(['current_password' => 'not-my-password']))
        ->assertRedirect(route('patient.change.password'))
        ->assertSessionHasErrors(['current_password' => 'Your current password is not correct.']);

    $this->assertAuthenticatedAs($this->patient);
    expect(Hash::check('old-secret-123', $this->patient->refresh()->password))->toBeTrue();
});

test('another user\'s password is not accepted as the old password', function () {
    User::factory()->create(['password' => Hash::make('someone-elses-pass')]);
    User::factory()->create(['password' => Hash::make('someone-elses-pass')]);

    $this->actingAs($this->patient)
        ->post(route('patient.change.password.update'), patientPasswordForm(['current_password' => 'someone-elses-pass']))
        ->assertSessionHasErrors('current_password');

    expect(Hash::check('old-secret-123', $this->patient->refresh()->password))->toBeTrue();
});

test('invalid input is rejected and the password is not changed', function (array $input, string $errorKey) {
    $this->actingAs($this->patient)
        ->from(route('patient.change.password'))
        ->post(route('patient.change.password.update'), patientPasswordForm($input))
        ->assertRedirect(route('patient.change.password'))
        ->assertSessionHasErrors($errorKey);

    $this->assertAuthenticatedAs($this->patient);
    expect(Hash::check('old-secret-123', $this->patient->refresh()->password))->toBeTrue();
})->with([
    'old password missing' => [['current_password' => ''], 'current_password'],
    'new password missing' => [['password' => ''], 'password'],
    'confirm password missing' => [['password_confirmation' => ''], 'password_confirmation'],
    'passwords do not match' => [['password_confirmation' => 'Something-Else-789'], 'password'],
    'new password too short' => [['password' => 'short', 'password_confirmation' => 'short'], 'password'],
    'new password same as old' => [['password' => 'old-secret-123', 'password_confirmation' => 'old-secret-123'], 'password'],
]);

test('all three fields are required', function () {
    $this->actingAs($this->patient)
        ->post(route('patient.change.password.update'), [])
        ->assertSessionHasErrors(['current_password', 'password', 'password_confirmation']);
});

test('the page shows the errors after a failed save', function () {
    $this->actingAs($this->patient)
        ->from(route('patient.change.password'))
        ->followingRedirects()
        ->post(route('patient.change.password.update'), patientPasswordForm(['password_confirmation' => 'Something-Else-789']))
        ->assertOk()
        ->assertSee('Your password was not changed.')
        ->assertSee('The new password and confirm password do not match.');
});

test('too many attempts are blocked for a while', function () {
    foreach (range(1, 6) as $attempt) {
        $this->actingAs($this->patient)
            ->post(route('patient.change.password.update'), patientPasswordForm(['current_password' => "guess-$attempt"]))
            ->assertSessionHasErrors('current_password');
    }

    $this->actingAs($this->patient)
        ->post(route('patient.change.password.update'), patientPasswordForm())
        ->assertTooManyRequests();

    expect(Hash::check('old-secret-123', $this->patient->refresh()->password))->toBeTrue();
});

test('doctors and guests cannot use the patient change password page', function () {
    $doctor = User::factory()->doctor()->create(['password' => Hash::make('old-secret-123')]);

    $this->actingAs($doctor)
        ->get(route('patient.change.password'))
        ->assertRedirect(route('doctor.dashboard'));

    $this->actingAs($doctor)
        ->post(route('patient.change.password.update'), patientPasswordForm())
        ->assertRedirect(route('doctor.dashboard'));

    expect(Hash::check('old-secret-123', $doctor->refresh()->password))->toBeTrue();

    auth()->logout();

    $this->get(route('patient.change.password'))->assertRedirect(route('login'));
    $this->post(route('patient.change.password.update'), patientPasswordForm())->assertRedirect(route('login'));
});
