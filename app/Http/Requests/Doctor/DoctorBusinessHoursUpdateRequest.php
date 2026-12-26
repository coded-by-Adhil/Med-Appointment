<?php

namespace App\Http\Requests\Doctor;

use App\Enums\WeekDay;
use App\Models\DoctorBusinessHour;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates the doctor "Profile Settings > Business Hours" form.
 *
 * Each day is sent as hours[day][...], day 1 = Monday ... 7 = Sunday, with
 * is_open (1/0), start_time and end_time typed like "09:00 AM".
 */
class DoctorBusinessHoursUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isDoctor();
    }

    /**
     * Turn the form into exactly seven days. A day that is missing or closed has no times;
     * times like "9:00 am" are tidied to "09:00 AM".
     */
    protected function prepareForValidation(): void
    {
        $input = (array) $this->input('hours', []);
        $hours = [];

        foreach (WeekDay::cases() as $day) {
            $row = is_array($input[$day->value] ?? null) ? $input[$day->value] : [];
            $isOpen = filter_var($row['is_open'] ?? false, FILTER_VALIDATE_BOOLEAN);

            $hours[$day->value] = [
                'is_open' => $isOpen ? 1 : 0,
                'start_time' => $isOpen ? $this->tidyTime($row['start_time'] ?? null) : null,
                'end_time' => $isOpen ? $this->tidyTime($row['end_time'] ?? null) : null,
            ];
        }

        $this->merge(['hours' => $hours]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $format = 'date_format:'.DoctorBusinessHour::DISPLAY_FORMAT;

        return [
            'hours' => ['required', 'array:'.implode(',', array_column(WeekDay::cases(), 'value'))],
            'hours.*.is_open' => ['required', 'boolean'],
            'hours.*.start_time' => ['nullable', 'required_if:hours.*.is_open,1', $format],
            'hours.*.end_time' => ['nullable', 'required_if:hours.*.is_open,1', $format, 'after:hours.*.start_time'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'hours.*.start_time' => 'from time',
            'hours.*.end_time' => 'to time',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'hours.*.start_time.required_if' => 'Enter the time you start, or mark this day as closed.',
            'hours.*.end_time.required_if' => 'Enter the time you finish, or mark this day as closed.',
            'hours.*.start_time.date_format' => 'Enter the time like 09:00 AM.',
            'hours.*.end_time.date_format' => 'Enter the time like 05:00 PM.',
            'hours.*.end_time.after' => 'The "To" time must be later than the "From" time.',
        ];
    }

    /**
     * "9:5 am" / " 09:05 pm " -> "09:05 AM" / "09:05 PM"; anything else is left for validation to reject.
     */
    private function tidyTime(mixed $value): ?string
    {
        $value = trim((string) $value);

        if ($value === '') {
            return null;
        }

        if (preg_match('/^(\d{1,2}):(\d{1,2})\s*([ap])\.?m\.?$/i', $value, $m)) {
            return sprintf('%02d:%02d %sM', (int) $m[1], (int) $m[2], strtoupper($m[3]));
        }

        return $value;
    }
}
