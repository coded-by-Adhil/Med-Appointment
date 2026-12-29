<?php

namespace App\Models;

use App\Enums\AppointmentType;
use App\Enums\BookingStatus;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * An appointment a patient booked with a doctor.
 *
 * @property int $id
 * @property int $patient_id
 * @property int $doctor_id
 * @property array<int, array{id: int, name: string, price: string}> $services
 * @property AppointmentType $appointment_type
 * @property CarbonInterface $appointment_date
 * @property string $start_time
 * @property string $end_time
 * @property BookingStatus $status
 * @property-read string $number
 */
class Booking extends Model
{
    protected $fillable = [
        'patient_id', 'doctor_id', 'doctor_clinic_id', 'speciality_name', 'services', 'appointment_type',
        'clinic_name', 'clinic_address', 'appointment_date', 'start_time', 'end_time',
        'first_name', 'last_name', 'phone', 'email', 'symptoms', 'reason', 'attachment',
        'total_amount', 'status', 'slot_key',
    ];

    protected function casts(): array
    {
        return [
            'services' => 'array',
            'appointment_type' => AppointmentType::class,
            'appointment_date' => 'date',
            'total_amount' => 'decimal:2',
            'status' => BookingStatus::class,
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    /** @return BelongsTo<User, $this> */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    /** @return HasOne<Payment, $this> */
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    /** Booking number shown to people, e.g. "APT000012". */
    protected function number(): Attribute
    {
        return Attribute::get(fn (): string => 'APT'.str_pad((string) $this->id, 6, '0', STR_PAD_LEFT));
    }

    public function invoiceNumber(): string
    {
        return 'INV'.str_pad((string) $this->id, 6, '0', STR_PAD_LEFT);
    }

    public function patientName(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }

    /** e.g. "Wed, 30 Dec 2026, 09:00 AM - 09:30 AM" */
    public function whenLabel(): string
    {
        return $this->appointment_date->format('D, j M Y').', '
            .DoctorBusinessHour::displayTime($this->start_time).' - '.DoctorBusinessHour::displayTime($this->end_time);
    }

    public function hasStarted(): bool
    {
        return $this->appointment_date->format('Y-m-d').' '.$this->start_time
            <= now(config('booking.timezone'))->format('Y-m-d H:i:s');
    }
}
