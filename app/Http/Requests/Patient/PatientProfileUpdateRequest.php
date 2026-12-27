<?php

namespace App\Http\Requests\Patient;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Validates the patient "Profile Settings" form.
 */
class PatientProfileUpdateRequest extends FormRequest
{
    /** Same values as the users.blood_group column. */
    public const BLOOD_GROUPS = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];

    public function authorize(): bool
    {
        return (bool) $this->user()?->isPatient();
    }

    /**
     * Emails are saved in lowercase, the same as at registration.
     */
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            $this->merge(['email' => Str::lower($this->input('email'))]);
        }
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $patientId = $this->user()->id;

        return [
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_photo' => ['nullable', 'boolean'],

            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'date_of_birth' => ['bail', 'required', 'date_format:d/m/Y', 'before:today', 'after:1899-12-31'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9][0-9\s\-()]{6,19}$/',
                Rule::unique('users', 'phone')->ignore($patientId)],
            'email' => ['required', 'string', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($patientId)],
            'blood_group' => ['required', Rule::in(self::BLOOD_GROUPS)],

            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'country' => ['required', 'string', 'max:100'],
            'pincode' => ['required', 'string', 'max:10', 'regex:/^[A-Za-z0-9][A-Za-z0-9 \-]{2,9}$/'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'photo' => 'profile photo',
            'phone' => 'phone number',
            'email' => 'email address',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'photo.max' => 'The profile photo must be below 4 MB.',
            'photo.mimes' => 'The profile photo must be a jpg, png or webp file.',
            'phone.regex' => 'Enter a valid phone number (digits, spaces, +, - and brackets only).',
            'date_of_birth.date_format' => 'Enter the date of birth as dd/mm/yyyy.',
            'date_of_birth.before' => 'The date of birth must be in the past.',
            'date_of_birth.after' => 'The date of birth must be in 1900 or later.',
            'pincode.regex' => 'Enter a valid pincode (3 to 10 letters or digits).',
        ];
    }
}
