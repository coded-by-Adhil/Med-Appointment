<?php

namespace App\Enums;

use InvalidArgumentException;

/**
 * User roles, stored as integers in users.role:
 *   1 = Patient
 *   2 = Doctor
 *
 * Admins are not users; they live in the separate admins table.
 * Never renumber an existing case: the numbers are stored in the database.
 */
enum UserRole: int
{
    case Patient = 1;
    case Doctor = 2;

    /**
     * Resolve a role from its name, e.g. "doctor" in ->middleware('role:doctor').
     */
    public static function fromName(string $name): self
    {
        foreach (self::cases() as $case) {
            if (strcasecmp($case->name, $name) === 0) {
                return $case;
            }
        }

        throw new InvalidArgumentException("Unknown user role [{$name}].");
    }

    /**
     * Human-readable label, e.g. "Patient".
     */
    public function label(): string
    {
        return $this->name;
    }
}
