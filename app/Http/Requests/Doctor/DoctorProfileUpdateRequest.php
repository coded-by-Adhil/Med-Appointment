<?php

namespace App\Http\Requests\Doctor;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates the doctor "Profile Settings > Basic Details" form.
 */
class DoctorProfileUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isDoctor();
    }

    /**
     * Tidy the input before it is validated:
     * - Known Languages arrive as one comma-separated string from the tags input.
     * - Membership rows left completely empty are ignored.
     */
    protected function prepareForValidation(): void
    {
        $languages = collect(explode(',', (string) $this->input('languages', '')))
            ->map(fn (string $language): string => trim((string) preg_replace('/\s+/u', ' ', $language)))
            ->filter(fn (string $language): bool => $language !== '')
            ->unique(fn (string $language): string => mb_strtolower($language))
            ->values()
            ->all();

        $memberships = collect((array) $this->input('memberships', []))
            ->filter(fn ($row): bool => is_array($row)
                && (trim((string) ($row['title'] ?? '')) !== '' || trim((string) ($row['about'] ?? '')) !== ''))
            ->map(fn (array $row): array => [
                'title' => $row['title'] ?? null,
                'about' => $row['about'] ?? null,
            ])
            ->values()
            ->all();

        $this->merge([
            'languages' => $languages,
            'memberships' => $memberships,
        ]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $doctorId = $this->user()->id;

        return [
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_photo' => ['nullable', 'boolean'],

            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'display_name' => ['required', 'string', 'max:150'],
            'designation' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9][0-9\s\-()]{6,19}$/',
                Rule::unique('users', 'phone')->ignore($doctorId)],
            'email' => ['required', 'string', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($doctorId)],

            'languages' => ['required', 'array', 'max:20'],
            'languages.*' => ['string', 'max:50'],

            'memberships' => ['array', 'max:20'],
            'memberships.*.title' => ['required', 'string', 'max:150'],
            'memberships.*.about' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'photo' => 'profile image',
            'phone' => 'phone number',
            'email' => 'email address',
            'languages' => 'known languages',
            'languages.*' => 'language',
            'memberships.*.title' => 'membership title',
            'memberships.*.about' => 'about membership',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'photo.max' => 'The profile image must be below 4 MB.',
            'photo.mimes' => 'The profile image must be a jpg, png or webp file.',
            'phone.regex' => 'Enter a valid phone number (digits, spaces, +, - and brackets only).',
            'languages.required' => 'Add at least one language you speak.',
        ];
    }
}
