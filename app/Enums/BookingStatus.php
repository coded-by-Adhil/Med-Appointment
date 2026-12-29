<?php

namespace App\Enums;

/**
 * Stored in bookings.status. Never renumber an existing case.
 */
enum BookingStatus: int
{
    case Pending = 1;
    case Confirmed = 2;
    case Completed = 3;
    case Cancelled = 4;

    public function label(): string
    {
        return $this->name;
    }

    /** Bootstrap badge class. */
    public function badge(): string
    {
        return match ($this) {
            self::Pending => 'bg-warning text-dark',
            self::Confirmed => 'bg-info-light',
            self::Completed => 'bg-success-light',
            self::Cancelled => 'bg-danger-light',
        };
    }

    /**
     * Statuses a doctor may move a booking to from this one.
     *
     * @return list<self>
     */
    public function next(): array
    {
        return match ($this) {
            self::Pending => [self::Confirmed, self::Cancelled],
            self::Confirmed => [self::Completed, self::Cancelled],
            default => [],
        };
    }
}
