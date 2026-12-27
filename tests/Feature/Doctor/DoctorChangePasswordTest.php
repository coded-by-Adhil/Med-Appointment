<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * The form as the doctor fills it in, with optional overrides.
 *
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function passwordForm(array $overrides = []): array
{
    return array_merge([
        'current_password' => 'old-secret-123',
        'password' => 'New-Secret-456',
        'password_confirmation' => 'New-Secret-456',
    ], $overrides);
}

beforeEach(function () {
    $this->doctor = User::factory()->doctor()->create(['password' => Hash::make('old-secret-123')]);
});

test('the page shows the change password form', function () {
    $this->actingAs($this->doctor)
        ->get(route('doctor.change.password'))
        ->assertOk()
        ->assertSee('action="'.route('doctor.change.password.update').'"', false)
        ->assertSee('name="current_password"', false)
        ->assertSee('name="password"', false)
        ->assertSee('name="password_confirmation"', false);
});

test('a doctor can change their password and is sent to the login page', function () {
    $this->actingAs($this->doctor)
        ->post(route('doctor.change.password.update'), passwordForm())
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('login'))
        ->assertSessionHas('status', 'Your password has been changed. Please log in with your new password.');

    $this->assertGuest();
    expect(Hash::check('New-Secret-456', $this->doctor->refresh()->password))->toBeTrue();

    // The login page shows the message.
    $this->get(route('login'))->assertSee('Your password has been changed.');

    // The new password works and the old one does not.
    $this->post(route('login'), ['email' => $this->doctor->email, 'password' => 'old-secret-123']);
    $this->assertGuest();

    $this->post(route('login'), ['email' => $this->doctor->email, 'password' => 'New-Secret-456'])
        ->assertRedirect(route('doctor.dashboard'));
    $this->assertAuthenticatedAs($this->doctor);
});

test('changing the password signs the doctor out on other devices', function () {
    config(['session.driver' => 'database']);
    $otherDoctor = User::factory()->doctor()->create();
    foreach ([[$this->doctor->id, 'phone'], [$this->doctor->id, 'laptop'], [$otherDoctor->id, 'theirs']] as [$userId, $id]) {
        DB::table('sessions')->insert(['id' => $id, 'user_id' => $userId, 'payload' => '', 'last_activity' => time()]);
    }

    $this->actingAs($this->doctor)
        ->post(route('doctor.change.password.update'), passwordForm())
        ->assertRedirect(route('login'));

    expect(DB::table('sessions')->where('user_id', $this->doctor->id)->count())->toBe(0)
        ->and(DB::table('sessions')->where('user_id', $otherDoctor->id)->count())->toBe(1);
});

test('a wrong old password is rejected', function () {
    $this->actingAs($this->doctor)
        ->from(route('doctor.change.password'))
        ->post(route('doctor.change.password.update'), passwordForm(['current_password' => 'not-my-password']))
        ->assertRedirect(route('doctor.change.password'))
        ->assertSessionHasErrors(['current_password' => 'Your old password is not correct.']);

    $this->assertAuthenticatedAs($this->doctor);
    expect(Hash::check('old-secret-123', $this->doctor->refresh()->password))->toBeTrue();
});

test('another user\'s password is not accepted as the old password', function () {
    User::factory()->doctor()->create(['password' => Hash::make('someone-elses-pass')]);
    User::factory()->create(['password' => Hash::make('someone-elses-pass')]);

    $this->actingAs($this->doctor)
        ->post(route('doctor.change.password.update'), passwordForm(['current_password' => 'someone-elses-pass']))
        ->assertSessionHasErrors('current_password');

    expect(Hash::check('old-secret-123', $this->doctor->refresh()->password))->toBeTrue();
});

test('invalid input is rejected and the password is not changed', function (array $input, string $errorKey) {
    $this->actingAs($this->doctor)
        ->from(route('doctor.change.password'))
        ->post(route('doctor.change.password.update'), passwordForm($input))
        ->assertRedirect(route('doctor.change.password'))
        ->assertSessionHasErrors($errorKey);

    $this->assertAuthenticatedAs($this->doctor);
    expect(Hash::check('old-secret-123', $this->doctor->refresh()->password))->toBeTrue();
})->with([
    'old password missing' => [['current_password' => ''], 'current_password'],
    'new password missing' => [['password' => ''], 'password'],
    'confirm password missing' => [['password_confirmation' => ''], 'password_confirmation'],
    'passwords do not match' => [['password_confirmation' => 'Something-Else-789'], 'password'],
    'new password too short' => [['password' => 'short', 'password_confirmation' => 'short'], 'password'],
    'new password same as old' => [['password' => 'old-secret-123', 'password_confirmation' => 'old-secret-123'], 'password'],
]);

test('all three fields are required', function () {
    $this->actingAs($this->doctor)
        ->post(route('doctor.change.password.update'), [])
        ->assertSessionHasErrors(['current_password', 'password', 'password_confirmation']);
});

test('the page shows the errors after a failed save', function () {
    $this->actingAs($this->doctor)
        ->from(route('doctor.change.password'))
        ->followingRedirects()
        ->post(route('doctor.change.password.update'), passwordForm(['password_confirmation' => 'Something-Else-789']))
        ->assertOk()
        ->assertSee('Your password was not changed.')
        ->assertSee('The new password and confirm password do not match.');
});

test('too many attempts are blocked for a while', function () {
    foreach (range(1, 6) as $attempt) {
        $this->actingAs($this->doctor)
            ->post(route('doctor.change.password.update'), passwordForm(['current_password' => "guess-$attempt"]))
            ->assertSessionHasErrors('current_password');
    }

    $this->actingAs($this->doctor)
        ->post(route('doctor.change.password.update'), passwordForm())
        ->assertTooManyRequests();

    expect(Hash::check('old-secret-123', $this->doctor->refresh()->password))->toBeTrue();
});

test('patients and guests cannot use the doctor change password page', function () {
    $patient = User::factory()->create(['password' => Hash::make('old-secret-123')]);

    $this->actingAs($patient)
        ->get(route('doctor.change.password'))
        ->assertRedirect(route('dashboard'));

    $this->actingAs($patient)
        ->post(route('doctor.change.password.update'), passwordForm())
        ->assertRedirect(route('dashboard'));

    expect(Hash::check('old-secret-123', $patient->refresh()->password))->toBeTrue();

    auth()->logout();

    $this->get(route('doctor.change.password'))->assertRedirect(route('login'));
    $this->post(route('doctor.change.password.update'), passwordForm())->assertRedirect(route('login'));
});
