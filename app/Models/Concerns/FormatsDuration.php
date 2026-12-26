<?php

namespace App\Models\Concerns;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

/**
 * Turns a start and end date into text such as "2 Years 3 Months".
 * Used by the doctor's experience and education entries; the profile pages'
 * script uses the same wording so the page and the server always agree.
 */
trait FormatsDuration
{
    /**
     * Whole months between the dates (until today when $end is null), e.g. "1 Year 5 Months".
     */
    public static function formatDuration(?CarbonInterface $start, ?CarbonInterface $end): string
    {
        if (! $start) {
            return '';
        }

        $months = max(0, (int) $start->copy()->startOfDay()->diffInMonths(($end ?? Carbon::today())->copy()->startOfDay()));
        $years = intdiv($months, 12);
        $months %= 12;

        $parts = [];
        if ($years > 0) {
            $parts[] = $years.' '.($years === 1 ? 'Year' : 'Years');
        }
        if ($months > 0 || $years === 0) {
            $parts[] = $months.' '.($months === 1 ? 'Month' : 'Months');
        }

        return implode(' ', $parts);
    }
}
