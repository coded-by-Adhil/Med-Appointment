<?php

namespace App\Models;

use App\Enums\WeekDay;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A doctor's working hours on one day of the week.
 *
 * @property int $id
 * @property int $user_id
 * @property WeekDay $day_of_week
 * @property bool $is_open
 * @property string|null $start_time "H:i:s", e.g. "09:00:00"
 * @property string|null $end_time "H:i:s", e.g. "17:30:00"
 */
class DoctorBusinessHour extends Model
{
    /** How times are typed and shown on the page, e.g. "09:30 AM". */
    public const DISPLAY_FORMAT = 'h:i A';

    protected $fillable = [
        'day_of_week', 'is_open', 'start_time', 'end_time',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'day_of_week' => WeekDay::class,
            'is_open' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * A stored time ("17:30:00") as shown on the page ("05:30 PM"), or null.
     */
    public static function displayTime(?string $time): ?string
    {
        return $time ? Carbon::createFromFormat('!H:i:s', $time)->format(self::DISPLAY_FORMAT) : null;
    }

    /**
     * e.g. "09:00 AM - 05:00 PM", or "Closed".
     */
    public function hoursLabel(): string
    {
        return $this->is_open
            ? self::displayTime($this->start_time).' - '.self::displayTime($this->end_time)
            : 'Closed';
    }
}
