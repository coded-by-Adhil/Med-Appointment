<?php

namespace App\Models;

use App\Models\Concerns\FormatsDuration;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A degree or course a doctor has studied.
 *
 * @property int $id
 * @property int $user_id
 * @property string|null $institution_logo
 * @property string $institution
 * @property string $course
 * @property CarbonInterface $start_date
 * @property CarbonInterface $end_date
 * @property string $description
 */
class DoctorEducation extends Model
{
    use FormatsDuration;

    protected $table = 'doctor_educations';

    protected $fillable = [
        'institution', 'course', 'start_date', 'end_date', 'description',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function logoUrl(): ?string
    {
        return $this->institution_logo ? asset('storage/'.$this->institution_logo) : null;
    }

    /**
     * Length of the course, e.g. "5 Years 6 Months" ("No of Years" on the page).
     */
    public function durationLabel(): string
    {
        return self::formatDuration($this->start_date, $this->end_date);
    }
}
