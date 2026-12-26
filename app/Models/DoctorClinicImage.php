<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One gallery photo of a doctor's clinic.
 *
 * @property int $id
 * @property int $doctor_clinic_id
 * @property string $image
 */
class DoctorClinicImage extends Model
{
    protected $fillable = ['image'];

    /**
     * @return BelongsTo<DoctorClinic, $this>
     */
    public function clinic(): BelongsTo
    {
        return $this->belongsTo(DoctorClinic::class, 'doctor_clinic_id');
    }

    public function url(): string
    {
        return asset('storage/'.$this->image);
    }
}
