<?php

namespace App\Support;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\User;
use Carbon\CarbonImmutable;

/**
 * Free appointment times, worked out from the doctor's saved business hours
 * minus what is already booked (by this doctor, or by this patient anywhere).
 */
class BookingSlots
{
    /**
     * @return array<string, list<string>> "Y-m-d" => ["09:00", "09:30", ...], only days with a free time
     */
    public static function all(User $doctor, User $patient): array
    {
        $now = CarbonImmutable::now(config('booking.timezone'));
        $last = $now->addDays(config('booking.days_ahead') - 1);
        $hours = $doctor->businessHours()->where('is_open', true)->get()->keyBy(fn ($hour) => $hour->day_of_week->value);

        $taken = Booking::query()
            ->where(fn ($query) => $query->where('doctor_id', $doctor->id)->orWhere('patient_id', $patient->id))
            ->where('status', '!=', BookingStatus::Cancelled)
            ->whereDate('appointment_date', '>=', $now->toDateString())
            ->whereDate('appointment_date', '<=', $last->toDateString())
            ->get(['appointment_date', 'start_time', 'end_time'])
            ->groupBy(fn (Booking $booking) => $booking->appointment_date->format('Y-m-d'));

        $length = config('booking.slot_minutes');
        $minutes = fn (string $time): int => (int) substr($time, 0, 2) * 60 + (int) substr($time, 3, 2);
        $slots = [];

        for ($day = $now->startOfDay(); $day->toDateString() <= $last->toDateString(); $day = $day->addDay()) {
            $open = $hours->get($day->dayOfWeekIso);

            if (! $open?->start_time || ! $open->end_time) {
                continue;
            }

            $date = $day->toDateString();
            $earliest = $date === $now->toDateString() ? $minutes($now->format('H:i')) + 1 : 0;

            for ($start = $minutes($open->start_time); $start + $length <= $minutes($open->end_time); $start += $length) {
                $busy = $taken->get($date, collect())->contains(
                    fn (Booking $booking) => $minutes($booking->start_time) < $start + $length && $minutes($booking->end_time) > $start
                );

                if ($start >= $earliest && ! $busy) {
                    $slots[$date][] = sprintf('%02d:%02d', intdiv($start, 60), $start % 60);
                }
            }
        }

        return $slots;
    }
}
