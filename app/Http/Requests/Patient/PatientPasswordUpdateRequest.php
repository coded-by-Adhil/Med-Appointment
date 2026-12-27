<?php

namespace App\Http\Requests\Patient;

use App\Http\Requests\Doctor\DoctorPasswordUpdateRequest;

/**
 * Validates the patient "Change Password" form. The rules and messages are the
 * same as for doctors; only who may submit it differs.
 */
class PatientPasswordUpdateRequest extends DoctorPasswordUpdateRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isPatient();
    }

    /**
     * The patient page calls the first field "Current Password".
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return array_merge(parent::attributes(), ['current_password' => 'current password']);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'current_password.required' => 'Enter your current password.',
            'current_password.current_password' => 'Your current password is not correct.',
            'password.different' => 'The new password must be different from your current password.',
        ]);
    }
}
