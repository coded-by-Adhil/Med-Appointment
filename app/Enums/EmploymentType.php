<?php

namespace App\Enums;

/**
 * Employment type of a doctor's work experience, stored as an integer in
 * doctor_experiences.employment_type:
 *   1 = Full Time
 *   2 = Part Time
 *
 * Never renumber an existing case: the numbers are stored in the database.
 */
enum EmploymentType: int
{
    case FullTime = 1;
    case PartTime = 2;

    /**
     * Human-readable label, e.g. "Full Time".
     */
    public function label(): string
    {
        return match ($this) {
            self::FullTime => 'Full Time',
            self::PartTime => 'Part Time',
        };
    }
}
