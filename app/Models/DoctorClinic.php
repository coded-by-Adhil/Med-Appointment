<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A clinic where a doctor sees patients.
 *
 * @property int $id
 * @property int $user_id
 * @property string|null $logo
 * @property string $name
 * @property string $location
 * @property string $address
 */
class DoctorClinic extends Model
{
    /** Most gallery photos one clinic can have. */
    public const MAX_IMAGES = 8;

    protected $fillable = [
        'name', 'location', 'address',
    ];

    /**
     * @return BelongsTo<User, $this>
     */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Gallery photos, in the order they were added.
     *
     * @return HasMany<DoctorClinicImage, $this>
     */
    public function images(): HasMany
    {
        return $this->hasMany(DoctorClinicImage::class)->orderBy('id');
    }

    public function logoUrl(): ?string
    {
        return $this->logo ? asset('storage/'.$this->logo) : null;
    }
}
