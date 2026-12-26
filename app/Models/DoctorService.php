<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A service a doctor offers under one of their specialities, with its price.
 *
 * @property int $id
 * @property int $doctor_speciality_id
 * @property string $name
 * @property string $price
 * @property string|null $about
 */
class DoctorService extends Model
{
    protected $fillable = [
        'name', 'price', 'about',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<DoctorSpeciality, $this>
     */
    public function doctorSpeciality(): BelongsTo
    {
        return $this->belongsTo(DoctorSpeciality::class);
    }

    /**
     * Only services of the given doctor (under any of their specialities).
     *
     * @param  Builder<DoctorService>  $query
     */
    public function scopeOwnedBy(Builder $query, User|int $doctor): void
    {
        $query->whereIn('doctor_speciality_id', DoctorSpeciality::query()
            ->select('id')
            ->where('user_id', $doctor instanceof User ? $doctor->id : $doctor));
    }
}
