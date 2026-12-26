<?php

namespace App\Http\Requests\Doctor;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates the doctor "Profile Settings > Education" form.
 *
 * Each entry is sent as educations[key][...]. Saved entries carry their id;
 * new ones have none. Entries missing from the form are deleted on save.
 */
class DoctorEducationUpdateRequest extends FormRequest
{
    /** Text fields of one entry, used to spot entries left completely empty. */
    private const TEXT_FIELDS = ['institution', 'course', 'start_date', 'end_date', 'description'];

    public function authorize(): bool
    {
        return (bool) $this->user()?->isDoctor();
    }

    /**
     * Drop new entries left completely empty.
     * Keys are kept as they are, so uploaded logos still line up with their entry.
     */
    protected function prepareForValidation(): void
    {
        $rows = [];

        foreach ((array) $this->input('educations', []) as $key => $row) {
            if (! is_array($row)) {
                continue;
            }

            $hasText = collect(self::TEXT_FIELDS)->contains(fn (string $field): bool => trim((string) ($row[$field] ?? '')) !== '');

            if (empty($row['id']) && ! $hasText && ! $this->hasFile("educations.$key.logo")) {
                continue;
            }

            $rows[$key] = $row;
        }

        $this->merge(['educations' => $rows]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'educations' => ['array', 'max:20'],
            'educations.*.id' => ['nullable', 'integer', 'distinct',
                Rule::exists('doctor_educations', 'id')->where('user_id', $this->user()->id)],
            'educations.*.logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'educations.*.remove_logo' => ['nullable', 'boolean'],
            'educations.*.institution' => ['required', 'string', 'max:150'],
            'educations.*.course' => ['required', 'string', 'max:150'],
            'educations.*.start_date' => ['required', 'date_format:d/m/Y', 'before_or_equal:today'],
            // May be in the future for a course the doctor is still doing.
            'educations.*.end_date' => ['required', 'date_format:d/m/Y', 'after_or_equal:educations.*.start_date'],
            'educations.*.description' => ['required', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'educations.*.logo' => 'logo',
            'educations.*.institution' => 'name of the institution',
            'educations.*.course' => 'course',
            'educations.*.start_date' => 'start date',
            'educations.*.end_date' => 'end date',
            'educations.*.description' => 'description',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'educations.*.id.exists' => 'This education no longer exists. Please reload the page.',
            'educations.*.logo.max' => 'The logo must be below 4 MB.',
            'educations.*.logo.mimes' => 'The logo must be a jpg, png or webp file.',
            'educations.*.start_date.date_format' => 'Enter the start date as DD/MM/YYYY.',
            'educations.*.end_date.date_format' => 'Enter the end date as DD/MM/YYYY.',
            'educations.*.start_date.before_or_equal' => 'The start date cannot be in the future.',
            'educations.*.end_date.after_or_equal' => 'The end date must be on or after the start date.',
        ];
    }
}
