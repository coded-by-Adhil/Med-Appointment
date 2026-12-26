<?php

namespace App\Http\Requests\Doctor;

use App\Models\DoctorClinic;
use App\Models\DoctorClinicImage;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Validates the doctor "Profile Settings > Clinics" form.
 *
 * Each clinic is sent as clinics[key][...]. Saved clinics carry their id;
 * new ones have none. Clinics missing from the form are deleted on save.
 * New gallery photos come in clinics[key][gallery][], and saved photos the
 * doctor removed in clinics[key][remove_images][] (their ids).
 */
class DoctorClinicUpdateRequest extends FormRequest
{
    /** Text fields of one clinic, used to spot clinics left completely empty. */
    private const TEXT_FIELDS = ['name', 'location', 'address'];

    public function authorize(): bool
    {
        return (bool) $this->user()?->isDoctor();
    }

    /**
     * Drop new clinics left completely empty.
     * Keys are kept as they are, so uploaded files still line up with their clinic.
     */
    protected function prepareForValidation(): void
    {
        $rows = [];

        foreach ((array) $this->input('clinics', []) as $key => $row) {
            if (! is_array($row)) {
                continue;
            }

            $hasText = collect(self::TEXT_FIELDS)->contains(fn (string $field): bool => trim((string) ($row[$field] ?? '')) !== '');
            $hasFiles = $this->hasFile("clinics.$key.logo") || ! empty($this->file("clinics.$key.gallery"));

            if (empty($row['id']) && ! $hasText && ! $hasFiles) {
                continue;
            }

            $rows[$key] = $row;
        }

        $this->merge(['clinics' => $rows]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'clinics' => ['array', 'max:10'],
            'clinics.*.id' => ['nullable', 'integer', 'distinct',
                Rule::exists('doctor_clinics', 'id')->where('user_id', $this->user()->id)],
            'clinics.*.logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'clinics.*.remove_logo' => ['nullable', 'boolean'],
            'clinics.*.name' => ['required', 'string', 'max:150'],
            'clinics.*.location' => ['required', 'string', 'max:150'],
            'clinics.*.address' => ['required', 'string', 'max:255'],
            'clinics.*.gallery' => ['nullable', 'array', 'max:'.DoctorClinic::MAX_IMAGES],
            'clinics.*.gallery.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'clinics.*.remove_images' => ['nullable', 'array'],
            'clinics.*.remove_images.*' => ['integer'],
        ];
    }

    /**
     * A clinic may not end up with more than DoctorClinic::MAX_IMAGES photos
     * (the ones it keeps plus the new ones).
     *
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                foreach ($this->input('clinics', []) as $key => $row) {
                    $newCount = count($this->file("clinics.$key.gallery") ?? []);
                    $keptCount = 0;

                    if (! empty($row['id'])) {
                        $keptCount = DoctorClinicImage::query()
                            ->where('doctor_clinic_id', (int) $row['id'])
                            ->whereNotIn('id', array_map('intval', (array) ($row['remove_images'] ?? [])))
                            ->count();
                    }

                    if ($keptCount + $newCount > DoctorClinic::MAX_IMAGES) {
                        $validator->errors()->add(
                            "clinics.$key.gallery",
                            'A clinic can have at most '.DoctorClinic::MAX_IMAGES." photos. It has {$keptCount}, so you can add "
                                .max(0, DoctorClinic::MAX_IMAGES - $keptCount).' more.'
                        );
                    }
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'clinics.*.logo' => 'logo',
            'clinics.*.name' => 'clinic name',
            'clinics.*.location' => 'location',
            'clinics.*.address' => 'address',
            'clinics.*.gallery' => 'gallery',
            'clinics.*.gallery.*' => 'gallery photo',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'clinics.max' => 'You can add up to 10 clinics.',
            'clinics.*.id.exists' => 'This clinic no longer exists. Please reload the page.',
            'clinics.*.logo.max' => 'The logo must be below 4 MB.',
            'clinics.*.logo.mimes' => 'The logo must be a jpg, png or webp file.',
            'clinics.*.gallery.max' => 'A clinic can have at most '.DoctorClinic::MAX_IMAGES.' photos.',
            'clinics.*.gallery.*.image' => 'Each gallery photo must be an image.',
            'clinics.*.gallery.*.max' => 'Each gallery photo must be below 4 MB.',
            'clinics.*.gallery.*.mimes' => 'Each gallery photo must be a jpg, png or webp file.',
        ];
    }
}
