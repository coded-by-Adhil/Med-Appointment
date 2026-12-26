<?php

namespace App\Enums;

/**
 * Day of the week, stored as an integer in doctor_business_hours.day_of_week:
 *   1 = Monday ... 7 = Sunday
 *
 * The numbers match Carbon's dayOfWeekIso, so a date's day can be found with
 * WeekDay::from($date->dayOfWeekIso).
 *
 * Never renumber an existing case: the numbers are stored in the database.
 */
enum WeekDay: int
{
    case Monday = 1;
    case Tuesday = 2;
    case Wednesday = 3;
    case Thursday = 4;
    case Friday = 5;
    case Saturday = 6;
    case Sunday = 7;

    /**
     * Day name, e.g. "Monday".
     */
    public function label(): string
    {
        return $this->name;
    }

    /**
     * Days a new doctor starts with as open (Monday to Friday).
     */
    public function isWorkingDayByDefault(): bool
    {
        return $this->value <= self::Friday->value;
    }
}
