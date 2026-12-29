<?php

namespace App\Support;

use App\Enums\AppointmentType;
use App\Models\User;
use Closure;
use Illuminate\Validation\Rule;

/**
 * Validation of each booking step, checked against the database. The same rules
 * run when a step is submitted and again before the payment is taken.
 */
class BookingRules
{
    /**
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    public static function for(int $step, User $doctor, User $patient, array $input): array
    {
        return match ($step) {
            1 => [
                'speciality' => ['required', 'integer', Rule::exists('doctor_specialities', 'id')->where('user_id', $doctor->id)],
                'services' => ['required', 'array', 'min:1'],
                'services.*' => ['integer', 'distinct', Rule::exists('doctor_services', 'id')
                    ->where('doctor_speciality_id', is_numeric($input['speciality'] ?? null) ? (int) $input['speciality'] : 0)],
            ],
            2 => [
                'appointment_type' => ['required', Rule::enum(AppointmentType::class)],
                'clinic_id' => [
                    'nullable', 'required_if:appointment_type,'.AppointmentType::Clinic->value, 'integer',
                    Rule::exists('doctor_clinics', 'id')->where('user_id', $doctor->id),
                ],
            ],
            3 => [
                'date' => ['required', 'date_format:Y-m-d'],
                'time' => ['required', 'date_format:H:i', function (string $attribute, mixed $value, Closure $fail) use ($doctor, $patient, $input) {
                    $date = is_string($input['date'] ?? null) ? $input['date'] : '';

                    if (! in_array($value, BookingSlots::all($doctor, $patient)[$date] ?? [], true)) {
                        $fail('That time is no longer available. Please choose another one.');
                    }
                }],
            ],
            4 => [
                'first_name' => ['required', 'string', 'max:100'],
                'last_name' => ['nullable', 'string', 'max:100'],
                'phone' => ['required', 'string', 'regex:/^\+?[0-9 \-]{7,20}$/'],
                'email' => ['required', 'email', 'max:255'],
                'symptoms' => ['nullable', 'string', 'max:255'],
                'reason' => ['required', 'string', 'max:1000'],
            ],
        };
    }

    /** @return array<string, string> */
    public static function messages(): array
    {
        return [
            'speciality.required' => 'Please select a speciality.',
            'services.required' => 'Please select at least one service.',
            'services.*.exists' => 'Please select services of the chosen speciality.',
            'appointment_type.required' => 'Please select an appointment type.',
            'clinic_id.required_if' => 'Please select a clinic.',
            'date.required' => 'Please select a date.',
            'time.required' => 'Please select a time.',
            'phone.regex' => 'Please enter a valid phone number.',
        ];
    }
}
