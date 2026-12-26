<?php

namespace App\Http\Requests\Doctor;

use App\Models\DoctorSpeciality;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Validates the doctor "Specialties & Services" form.
 *
 * Each speciality is sent as specialities[key][speciality_id], with its
 * services in specialities[key][services][key][...]. Saved services carry
 * their id; new ones have none. Specialities and services missing from the
 * form are deleted on save.
 */
class DoctorSpecialityServicesUpdateRequest extends FormRequest
{
    /** Fields of one service, used to spot service rows left completely empty. */
    private const SERVICE_FIELDS = ['name', 'price', 'about'];

    public function authorize(): bool
    {
        return (bool) $this->user()?->isDoctor();
    }

    /**
     * Drop new service rows left completely empty, and specialities with no
     * speciality chosen and no services. Keys are kept as they are, so errors
     * show next to the right field.
     */
    protected function prepareForValidation(): void
    {
        $groups = [];

        foreach ((array) $this->input('specialities', []) as $groupKey => $group) {
            if (! is_array($group)) {
                continue;
            }

            $services = [];
            foreach ((array) ($group['services'] ?? []) as $serviceKey => $service) {
                if (! is_array($service)) {
                    continue;
                }

                $hasText = collect(self::SERVICE_FIELDS)
                    ->contains(fn (string $field): bool => trim((string) ($service[$field] ?? '')) !== '');

                if (empty($service['id']) && ! $hasText) {
                    continue;
                }

                $services[$serviceKey] = $service;
            }

            if (trim((string) ($group['speciality_id'] ?? '')) === '' && $services === []) {
                continue;
            }

            $group['services'] = $services;
            $groups[$groupKey] = $group;
        }

        $this->merge(['specialities' => $groups]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $doctorId = $this->user()->id;

        return [
            'specialities' => ['array', 'max:'.DoctorSpeciality::MAX_PER_DOCTOR],
            'specialities.*.speciality_id' => ['required', 'integer', 'distinct', Rule::exists('specialities', 'id')],
            'specialities.*.services' => ['required', 'array', 'max:'.DoctorSpeciality::MAX_SERVICES],
            'specialities.*.services.*.id' => ['nullable', 'integer', 'distinct',
                // Only this doctor's services can be updated.
                Rule::exists('doctor_services', 'id')->where(fn (Builder $query) => $query->whereIn(
                    'doctor_speciality_id',
                    DoctorSpeciality::query()->select('id')->where('user_id', $doctorId)
                )),
            ],
            'specialities.*.services.*.name' => ['required', 'string', 'max:150'],
            'specialities.*.services.*.price' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:99999999.99'],
            'specialities.*.services.*.about' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * A service name may appear once under each speciality (any letter case).
     * The same name under two different specialities is fine.
     *
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                foreach ((array) $this->input('specialities', []) as $groupKey => $group) {
                    $seen = [];

                    foreach ((array) ($group['services'] ?? []) as $serviceKey => $service) {
                        $name = mb_strtolower(trim((string) ($service['name'] ?? '')));
                        if ($name === '') {
                            continue;
                        }

                        if (isset($seen[$name])) {
                            $validator->errors()->add(
                                "specialities.$groupKey.services.$serviceKey.name",
                                'You have already added this service under this speciality.'
                            );
                        }

                        $seen[$name] = true;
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
            'specialities.*.speciality_id' => 'speciality',
            'specialities.*.services.*.name' => 'service name',
            'specialities.*.services.*.price' => 'price',
            'specialities.*.services.*.about' => 'about service',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'specialities.max' => 'You can add up to '.DoctorSpeciality::MAX_PER_DOCTOR.' specialities.',
            'specialities.*.speciality_id.required' => 'Select a speciality.',
            'specialities.*.speciality_id.integer' => 'Select a speciality from the list.',
            'specialities.*.speciality_id.distinct' => 'You have already added this speciality. Add the services to that one instead.',
            'specialities.*.speciality_id.exists' => 'This speciality is no longer available. Please choose another.',
            'specialities.*.services.required' => 'Add at least one service for this speciality.',
            'specialities.*.services.max' => 'You can add up to '.DoctorSpeciality::MAX_SERVICES.' services under one speciality.',
            'specialities.*.services.*.id.exists' => 'This service no longer exists. Please reload the page.',
            'specialities.*.services.*.id.distinct' => 'This service is listed twice. Please reload the page.',
            'specialities.*.services.*.name.required' => 'Enter the service name.',
            'specialities.*.services.*.price.required' => 'Enter the price.',
            'specialities.*.services.*.price.numeric' => 'Enter the price as a number, like 450 or 450.50.',
            'specialities.*.services.*.price.decimal' => 'Enter the price as a number, like 450 or 450.50.',
            'specialities.*.services.*.price.min' => 'The price cannot be negative.',
            'specialities.*.services.*.price.max' => 'The price is too high.',
        ];
    }
}
