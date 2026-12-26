<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A speciality a doctor offers, with the services under it.
 *
 * @property int $id
 * @property int $user_id
 * @property int $speciality_id
 */
class DoctorSpeciality extends Model
{
    /** Most specialities one doctor can list. */
    public const MAX_PER_DOCTOR = 10;

    /** Most services one doctor can list under one speciality. */
    public const MAX_SERVICES = 20;

    protected $table = 'doctor_specialities';

    protected $fillable = [
        'speciality_id',
    ];

    /**
     * @return BelongsTo<User, $this>
     */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return BelongsTo<Speciality, $this>
     */
    public function speciality(): BelongsTo
    {
        return $this->belongsTo(Speciality::class);
    }

    /**
     * Services under this speciality, in the order they were added.
     *
     * @return HasMany<DoctorService, $this>
     */
    public function services(): HasMany
    {
        return $this->hasMany(DoctorService::class)->orderBy('id');
    }
}
