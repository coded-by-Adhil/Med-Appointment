<?php

namespace App\Http\Requests\Doctor;

use App\Enums\EmploymentType;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates the doctor "Profile Settings > Experience" form.
 *
 * Each entry is sent as experiences[key][...]. Saved entries carry their id;
 * new ones have none. Entries missing from the form are deleted on save.
 */
class DoctorExperienceUpdateRequest extends FormRequest
{
    /** Text fields of one entry, used to spot entries left completely empty. */
    private const TEXT_FIELDS = ['title', 'hospital', 'location', 'job_description', 'start_date', 'end_date'];

    public function authorize(): bool
    {
        return (bool) $this->user()?->isDoctor();
    }

    /**
     * Drop new entries left completely empty, and clear the end date of a current job.
     * Keys are kept as they are, so uploaded logos still line up with their entry.
     */
    protected function prepareForValidation(): void
    {
        $rows = [];

        foreach ((array) $this->input('experiences', []) as $key => $row) {
            if (! is_array($row)) {
                continue;
            }

            $isCurrent = filter_var($row['is_current'] ?? false, FILTER_VALIDATE_BOOLEAN);
            $hasText = collect(self::TEXT_FIELDS)->contains(fn (string $field): bool => trim((string) ($row[$field] ?? '')) !== '');

            if (empty($row['id']) && ! $hasText && ! $isCurrent && ! $this->hasFile("experiences.$key.logo")) {
                continue;
            }

            $row['is_current'] = $isCurrent ? 1 : 0;
            if ($isCurrent) {
                $row['end_date'] = null;
            }

            $rows[$key] = $row;
        }

        $this->merge(['experiences' => $rows]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'experiences' => ['array', 'max:30'],
            'experiences.*.id' => ['nullable', 'integer', 'distinct',
                Rule::exists('doctor_experiences', 'id')->where('user_id', $this->user()->id)],
            'experiences.*.logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'experiences.*.remove_logo' => ['nullable', 'boolean'],
            'experiences.*.title' => ['nullable', 'string', 'max:150'],
            'experiences.*.hospital' => ['required', 'string', 'max:150'],
            'experiences.*.location' => ['required', 'string', 'max:150'],
            'experiences.*.employment_type' => ['required', Rule::enum(EmploymentType::class)],
            'experiences.*.job_description' => ['required', 'string', 'max:2000'],
            'experiences.*.start_date' => ['required', 'date_format:d/m/Y', 'before_or_equal:today'],
            'experiences.*.end_date' => ['nullable', 'required_unless:experiences.*.is_current,1', 'date_format:d/m/Y',
                'after_or_equal:experiences.*.start_date', 'before_or_equal:today'],
            'experiences.*.is_current' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'experiences.*.logo' => 'hospital logo',
            'experiences.*.title' => 'title',
            'experiences.*.hospital' => 'hospital',
            'experiences.*.location' => 'location',
            'experiences.*.employment_type' => 'employment',
            'experiences.*.job_description' => 'job description',
            'experiences.*.start_date' => 'start date',
            'experiences.*.end_date' => 'end date',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'experiences.*.id.exists' => 'This experience no longer exists. Please reload the page.',
            'experiences.*.logo.max' => 'The hospital logo must be below 4 MB.',
            'experiences.*.logo.mimes' => 'The hospital logo must be a jpg, png or webp file.',
            'experiences.*.start_date.date_format' => 'Enter the start date as DD/MM/YYYY.',
            'experiences.*.end_date.date_format' => 'Enter the end date as DD/MM/YYYY.',
            'experiences.*.start_date.before_or_equal' => 'The start date cannot be in the future.',
            'experiences.*.end_date.before_or_equal' => 'The end date cannot be in the future.',
            'experiences.*.end_date.after_or_equal' => 'The end date must be on or after the start date.',
            'experiences.*.end_date.required_unless' => 'Enter an end date, or tick "I Currently Working Here".',
        ];
    }
}
