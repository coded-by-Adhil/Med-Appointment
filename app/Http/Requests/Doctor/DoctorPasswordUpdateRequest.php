<?php

namespace App\Http\Requests\Doctor;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

/**
 * Validates the doctor "Change Password" form.
 *
 * The old password is checked against the logged-in doctor's own saved
 * password only (the current_password rule). The new password follows the
 * same rules as registration (Password::defaults()).
 */
class DoctorPasswordUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isDoctor();
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'current_password' => ['required', 'string', 'current_password:web'],
            'password' => ['required', 'string', 'confirmed', 'different:current_password', Password::defaults()],
            'password_confirmation' => ['required', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'current_password' => 'old password',
            'password' => 'new password',
            'password_confirmation' => 'confirm password',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'current_password.required' => 'Enter your old password.',
            'current_password.current_password' => 'Your old password is not correct.',
            'password.required' => 'Enter a new password.',
            'password.confirmed' => 'The new password and confirm password do not match.',
            'password.different' => 'The new password must be different from your old password.',
            'password_confirmation.required' => 'Confirm your new password.',
        ];
    }
}
