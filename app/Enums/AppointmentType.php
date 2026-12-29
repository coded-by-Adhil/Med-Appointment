<?php

namespace App\Enums;

/**
 * Stored in bookings.appointment_type. Never renumber an existing case.
 */
enum AppointmentType: int
{
    case Clinic = 1;
    case VideoCall = 2;
    case AudioCall = 3;

    public function label(): string
    {
        return match ($this) {
            self::Clinic => 'Clinic',
            self::VideoCall => 'Video Call',
            self::AudioCall => 'Audio Call',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Clinic => 'isax-hospital5',
            self::VideoCall => 'isax-video5',
            self::AudioCall => 'isax-call5',
        };
    }
}
