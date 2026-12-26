<?php

namespace App\Models;

use App\Enums\EmploymentType;
use App\Models\Concerns\FormatsDuration;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A place a doctor has worked (or still works).
 *
 * @property int $id
 * @property int $user_id
 * @property string|null $hospital_logo
 * @property string|null $title
 * @property string $hospital
 * @property string $location
 * @property EmploymentType $employment_type
 * @property string $job_description
 * @property CarbonInterface $start_date
 * @property CarbonInterface|null $end_date
 * @property bool $is_current
 */
class DoctorExperience extends Model
{
    use FormatsDuration;

    protected $fillable = [
        'title', 'hospital', 'location', 'employment_type', 'job_description',
        'start_date', 'end_date', 'is_current',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'employment_type' => EmploymentType::class,
            'start_date' => 'date',
            'end_date' => 'date',
            'is_current' => 'boolean',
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
        return $this->hospital_logo ? asset('storage/'.$this->hospital_logo) : null;
    }

    /**
     * Length of this experience, e.g. "2 Years 3 Months" (until today while current).
     */
    public function durationLabel(): string
    {
        return self::formatDuration($this->start_date, $this->is_current ? null : $this->end_date);
    }
}
